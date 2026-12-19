<?php

declare(strict_types=1);

namespace App;

/**
 * Wykrywa dostępny kompilator C++ i uruchamia kompilację w trybie C++11.
 *
 * Kolejność: g++ → clang++ → MSVC (Visual Studio). Dzięki temu aplikacja jest
 * przenośna, a na tej maszynie korzysta z gotowego MSVC 2022.
 */
final class CppCompiler
{
    private const CACHE_VERSION = 2;

    /** @var array<string, mixed>|null */
    private static ?array $toolchain = null;

    /**
     * @return array<string, mixed>
     */
    public static function toolchain(): array
    {
        if (self::$toolchain !== null) {
            return self::$toolchain;
        }

        $cached = self::readCache();
        if ($cached !== null) {
            self::$toolchain = $cached;
            return $cached;
        }

        $detected = self::detect();
        self::writeCache($detected);
        self::$toolchain = $detected;

        return $detected;
    }

    /**
     * @return array{id:string,name:string,version:string,standard:string}
     */
    public static function info(): array
    {
        $toolchain = self::toolchain();

        return [
            'id' => (string) $toolchain['id'],
            'name' => (string) $toolchain['name'],
            'version' => (string) $toolchain['version'],
            'standard' => 'C++11',
        ];
    }

    /**
     * Kompiluje plik main.cpp z katalogu roboczego i zwraca ścieżkę program.exe.
     *
     * @return array{success:bool,output:string,durationMs:int,timedOut:bool,standardLabel:string}
     */
    public static function compile(string $runDirectory, string $standard = 'c++11', int $timeoutSeconds = 25): array
    {
        $toolchain = self::toolchain();
        $flag = self::standardFlag($toolchain, $standard);

        if ($toolchain['id'] === 'msvc') {
            $command = [
                (string) $toolchain['path'],
                '/nologo',
                '/EHsc',
                '/MT',
                '/utf-8',
                '/W3',
                '/permissive-',
                $flag,
                '/Fe:program.exe',
                '/Fo:program.obj',
                'main.cpp',
            ];
            $environment = is_array($toolchain['env'] ?? null) ? $toolchain['env'] : null;
        } else {
            $command = [
                (string) $toolchain['path'],
                $flag,
                '-O2',
                '-pipe',
                '-Wall',
                '-Wextra',
                '-finput-charset=UTF-8',
                '-fexec-charset=UTF-8',
                'main.cpp',
                '-o',
                'program.exe',
            ];
            $environment = null;
        }

        $run = Sandbox::runProcess($command, $runDirectory, '', $timeoutSeconds, 262144, $environment);
        $executable = $runDirectory . DIRECTORY_SEPARATOR . 'program.exe';
        $success = $run['exitCode'] === 0 && is_file($executable);

        $output = trim(self::normalize($run['stdout'] . "\n" . $run['stderr']));
        $output = self::scrubPaths($output, $runDirectory);

        if ($run['timedOut']) {
            $output = trim($output . "\nKompilacja przekroczyła limit czasu (" . $timeoutSeconds . ' s).');
        }

        return [
            'success' => $success,
            'output' => $output,
            'durationMs' => $run['durationMs'],
            'timedOut' => $run['timedOut'],
            'standardLabel' => self::standardLabel($standard),
        ];
    }

    /**
     * @return array{stdout:string,stderr:string,exitCode:int,timedOut:bool,truncated:bool,durationMs:int}
     */
    public static function run(string $executable, string $stdin = '', int $timeoutSeconds = 3, int $maxBytes = 131072): array
    {
        return Sandbox::runProcess(
            [$executable],
            dirname($executable),
            $stdin,
            $timeoutSeconds,
            $maxBytes,
            self::runtimeEnvironment()
        );
    }

    /**
     * @return array<string, string>
     */
    private static function runtimeEnvironment(): array
    {
        $environment = [
            'SystemRoot' => (string) (getenv('SystemRoot') ?: 'C:\\Windows'),
            'WINDIR' => (string) (getenv('WINDIR') ?: 'C:\\Windows'),
            'TEMP' => (string) (getenv('TEMP') ?: sys_get_temp_dir()),
            'TMP' => (string) (getenv('TMP') ?: sys_get_temp_dir()),
            'PATH' => (string) (getenv('PATH') ?: ''),
            'COMSPEC' => (string) (getenv('COMSPEC') ?: 'C:\\Windows\\System32\\cmd.exe'),
            'PATHEXT' => '.COM;.EXE;.BAT;.CMD',
            'LANG' => 'pl_PL.UTF-8',
        ];

        return $environment;
    }

    /**
     * @return array<string, mixed>
     */
    private static function detect(): array
    {
        foreach (['g++', 'clang++'] as $candidate) {
            $path = self::findInPath($candidate . '.exe');
            if ($path === null) {
                continue;
            }

            $versionRun = Sandbox::runProcess([$path, '--version'], CQ_STORAGE, '', 10, 32768);
            $firstLine = trim(strtok($versionRun['stdout'], "\n") ?: '');
            if ($firstLine === '') {
                continue;
            }

            $id = str_contains(strtolower($firstLine), 'clang') ? 'clang' : 'gcc';
            return [
                'id' => $id,
                'name' => $id === 'clang' ? 'Clang' : 'GCC',
                'version' => $firstLine,
                'path' => $path,
                'env' => null,
                'detectedAt' => date(DATE_ATOM),
            ];
        }

        $msvc = self::detectMsvc();
        if ($msvc !== null) {
            return $msvc;
        }

        throw new \RuntimeException(
            Lang::t('Nie znaleziono kompilatora C++. Zainstaluj MinGW-w64 (g++), LLVM (clang++) albo Visual Studio z obciążeniem „Programowanie aplikacji desktopowych w C++”.', 'No C++ compiler was found. Install MinGW-w64 (g++), LLVM (clang++) or Visual Studio with the “Desktop development with C++” workload.')
        );
    }

    /**
     * @return array<string, mixed>|null
     */
    private static function detectMsvc(): ?array
    {
        $vswhere = 'C:\\Program Files (x86)\\Microsoft Visual Studio\\Installer\\vswhere.exe';
        $installation = null;

        if (is_file($vswhere)) {
            $run = Sandbox::runProcess(
                [$vswhere, '-latest', '-products', '*', '-requires', 'Microsoft.VisualStudio.Component.VC.Tools.x86.x64', '-property', 'installationPath'],
                CQ_STORAGE,
                '',
                20,
                32768
            );
            $candidate = trim($run['stdout']);
            if ($candidate !== '' && is_dir($candidate)) {
                $installation = rtrim($candidate, "\\/");
            }
        }

        if ($installation === null) {
            $fallback = 'C:\\Program Files\\Microsoft Visual Studio\\2022\\Community';
            if (is_dir($fallback . '\\VC\\Tools\\MSVC')) {
                $installation = $fallback;
            }
        }

        if ($installation === null) {
            return null;
        }

        $clCandidates = glob($installation . '\\VC\\Tools\\MSVC\\*\\bin\\Hostx64\\x64\\cl.exe') ?: [];
        rsort($clCandidates, SORT_NATURAL);
        $cl = $clCandidates[0] ?? null;
        if ($cl === null || !is_file($cl)) {
            return null;
        }

        $vsDevCmd = $installation . '\\Common7\\Tools\\VsDevCmd.bat';
        if (!is_file($vsDevCmd)) {
            return null;
        }

        $environment = self::captureVsEnvironment($vsDevCmd);
        if ($environment === null) {
            return null;
        }

        $version = '19.x';
        if (preg_match('/MSVC\\\\([0-9]+)\.([0-9]+)/i', $cl, $matches) === 1) {
            $version = '19.' . $matches[2] . ' (' . $matches[1] . '.' . $matches[2] . ')';
        }

        return [
            'id' => 'msvc',
            'name' => 'MSVC / Visual Studio',
            'version' => $version,
            'path' => $cl,
            'env' => $environment,
            'detectedAt' => date(DATE_ATOM),
        ];
    }

    /**
     * Odpala VsDevCmd.bat raz, przechwytuje zmienne środowiskowe i zapisuje je
     * w pamięci podręcznej. Dzięki temu każde uruchomienie nie płaci za
     * inicjalizację Visual Studio.
     *
     * @return array<string, string>|null
     */
    private static function captureVsEnvironment(string $vsDevCmd): ?array
    {
        if (!is_dir(CQ_STORAGE)) {
            @mkdir(CQ_STORAGE, 0775, true);
        }

        $scriptPath = CQ_STORAGE . DIRECTORY_SEPARATOR . 'msvc-env.bat';
        $script = "@echo off\r\n"
            . 'call "' . $vsDevCmd . '" -arch=x64 -host_arch=x64 -no_logo >nul 2>&1' . "\r\n"
            . "set\r\n";
        file_put_contents($scriptPath, $script);

        $run = Sandbox::runProcess(
            [(string) (getenv('COMSPEC') ?: 'C:\\Windows\\System32\\cmd.exe'), '/d', '/c', $scriptPath],
            CQ_STORAGE,
            '',
            45,
            262144
        );

        $env = [];
        foreach (preg_split('/\r?\n/', $run['stdout']) ?: [] as $line) {
            if (preg_match('/^([A-Za-z_][A-Za-z0-9_()]*)=(.*)$/', $line, $matches) === 1) {
                $env[$matches[1]] = $matches[2];
            }
        }

        if (!isset($env['INCLUDE'], $env['LIB'])) {
            @unlink($scriptPath);
            return null;
        }

        // Wymuszamy angielskie komunikaty kompilatora (spójne komunikaty błędów).
        $env['VSLANG'] = '1033';
        $env['LANG'] = 'pl_PL.UTF-8';

        @unlink($scriptPath);

        return $env;
    }

    private static function findInPath(string $executable): ?string
    {
        $path = (string) getenv('PATH');
        foreach (explode(PATH_SEPARATOR, $path) as $directory) {
            $directory = trim($directory, " \"");
            if ($directory === '') {
                continue;
            }
            $candidate = rtrim($directory, "\\/") . DIRECTORY_SEPARATOR . $executable;
            if (is_file($candidate)) {
                return $candidate;
            }
        }

        return null;
    }

    /**
     * @param array<string, mixed> $toolchain
     */
    private static function standardFlag(array $toolchain, string $standard): string
    {
        $standard = strtolower(trim($standard));
        if (!in_array($standard, ['c++11', 'c++14', 'c++17', 'c++20', 'c++23', 'c++26'], true)) {
            $standard = 'c++11';
        }

        if ($toolchain['id'] === 'msvc') {
            return match ($standard) {
                'c++11', 'c++14' => '/std:c++14',
                'c++17' => '/std:c++17',
                'c++20' => '/std:c++20',
                default => '/std:c++latest',
            };
        }

        return match ($standard) {
            'c++26' => '-std=c++2c',
            default => '-std=' . $standard,
        };
    }

    public static function standardLabel(string $standard): string
    {
        $standard = strtolower(trim($standard));
        return match ($standard) {
            'c++14' => 'C++14',
            'c++17' => 'C++17',
            'c++20' => 'C++20',
            'c++23' => 'C++23',
            'c++26' => 'C++26',
            default => 'C++11',
        };
    }

    /**
     * @return array<string, mixed>|null
     */
    private static function readCache(): ?array
    {
        $path = CQ_STORAGE . '/compiler.json';
        if (!is_file($path)) {
            return null;
        }

        $data = json_decode((string) @file_get_contents($path), true);
        if (!is_array($data) || (int) ($data['cacheVersion'] ?? 0) !== self::CACHE_VERSION) {
            return null;
        }

        if (!is_file((string) ($data['path'] ?? ''))) {
            return null;
        }

        if (($data['id'] ?? '') === 'msvc' && !is_array($data['env'] ?? null)) {
            return null;
        }

        return $data;
    }

    /**
     * @param array<string, mixed> $toolchain
     */
    private static function writeCache(array $toolchain): void
    {
        $toolchain['cacheVersion'] = self::CACHE_VERSION;
        $toolchain['cachedAt'] = date(DATE_ATOM);
        @file_put_contents(
            CQ_STORAGE . '/compiler.json',
            json_encode($toolchain, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT)
        );
    }

    private static function normalize(string $text): string
    {
        return str_replace(["\r\n", "\r"], "\n", $text);
    }

    private static function scrubPaths(string $text, string $runDirectory): string
    {
        $variants = array_unique([
            $runDirectory . DIRECTORY_SEPARATOR,
            str_replace('\\', '/', $runDirectory) . '/',
            $runDirectory,
            str_replace('\\', '/', $runDirectory),
        ]);

        $text = str_replace($variants, '', $text);
        return preg_replace('~(?:[A-Za-z]:)?[^\s"\'<>]*[\\\\/]runs[\\\\/][0-9]{8}-[0-9]{6}-[a-f0-9]{12}[\\\\/]~i', '', $text) ?? $text;
    }
}
