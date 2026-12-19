<?php

declare(strict_types=1);

namespace App;

final class ExerciseRunner
{
    public function __construct(private readonly string $lang = 'pl')
    {
    }

    private function t(string $pl, string $en): string
    {
        return $this->lang === 'en' ? $en : $pl;
    }

    private const MAX_CODE_BYTES = 60000;
    private const MAX_TESTS = 12;
    private const DEFAULT_TIMEOUT = 3;
    private const COMPILE_TIMEOUT = 25;

    /**
     * @return array<string, mixed>
     */
    public function runExercise(string $exerciseId, string $code): array
    {
        $found = Curriculum::findExercise($exerciseId, $this->lang);
        if ($found === null) {
            throw new \InvalidArgumentException($this->t('Nie znaleziono takiego zadania.', 'No such exercise was found.'));
        }

        $exercise = $found['lesson']['exercise'];
        $tests = $exercise['tests'] ?? [];
        if ($tests === []) {
            throw new \RuntimeException($this->t('To zadanie nie ma jeszcze skonfigurowanych testów.', 'This exercise has no tests configured yet.'));
        }

        $code = Sandbox::normalizeCode($code);
        if (trim($code) === '') {
            throw new \InvalidArgumentException($this->t('Napisz trochę kodu, zanim uruchomisz testy.', 'Write some code before running the tests.'));
        }
        if (strlen($code) > self::MAX_CODE_BYTES) {
            throw new \InvalidArgumentException($this->t('Kod jest zbyt długi (limit 60 kB).', 'The code is too long (60 kB limit).'));
        }

        $forbidden = Sandbox::forbiddenConstructs($code);
        if ($forbidden !== []) {
            throw new \InvalidArgumentException(
                $this->t('Kod zawiera niedozwolone konstrukcje: ', 'The code contains forbidden constructs: ') . implode(', ', $forbidden)
                . $this->t('. W tej piaskownicy nie uruchamiamy procesów ani połączeń sieciowych.', '. This sandbox does not run processes or network connections.')
            );
        }

        $standard = (string) ($exercise['standard'] ?? $found['module']['standard'] ?? 'c++11');
        $standard = CppCompiler::standardLabel($standard) === 'C++11' ? 'c++11' : strtolower($standard);

        $runDirectory = Sandbox::makeRunDirectory();
        file_put_contents($runDirectory . DIRECTORY_SEPARATOR . 'main.cpp', $code);

        $results = [];
        $console = '';
        $warnings = [];
        $started = microtime(true);

        try {
            $compileStarted = microtime(true);
            $compile = CppCompiler::compile($runDirectory, $standard, self::COMPILE_TIMEOUT);
            $compile['durationMs'] = (int) round((microtime(true) - $compileStarted) * 1000);

            if (!$compile['success']) {
                return [
                    'passed' => false,
                    'compiled' => false,
                    'compile' => $compile,
                    'tests' => [],
                    'console' => '',
                    'warnings' => [],
                    'durationMs' => (int) round((microtime(true) - $started) * 1000),
                    'xp' => 0,
                ];
            }

            $warnings = $this->extractWarnings($compile['output']);
            $executable = $runDirectory . DIRECTORY_SEPARATOR . 'program.exe';

            foreach (array_slice($tests, 0, self::MAX_TESTS) as $index => $test) {
                $testStarted = microtime(true);
                try {
                    $result = $this->runTest($test, $code, $executable, $runDirectory);
                } catch (\Throwable $exception) {
                    $result = [
                        'passed' => false,
                        'message' => $this->t('Błąd wykonania testu: ', 'Test execution error: ') . $exception->getMessage(),
                        'actual' => null,
                        'expected' => null,
                        'console' => '',
                        'warnings' => [],
                    ];
                }

                $result['name'] = (string) ($test['name'] ?? ('Test ' . ($index + 1)));
                $result['durationMs'] = (int) round((microtime(true) - $testStarted) * 1000);
                if (isset($test['stdin']) && trim((string) $test['stdin']) !== '') {
                    $stdin = (string) $test['stdin'];
                    $result['stdin'] = strlen($stdin) > 600 ? mb_strcut($stdin, 0, 600, 'UTF-8') . '…' : $stdin;
                }
                $results[] = $result;

                if (($result['console'] ?? '') !== '' && $console === '') {
                    $console = (string) $result['console'];
                }
            }
        } finally {
            Sandbox::deleteDirectory($runDirectory);
        }

        $passed = $results !== [] && !in_array(false, array_column($results, 'passed'), true);

        return [
            'passed' => $passed,
            'compiled' => true,
            'compile' => $compile,
            'tests' => $results,
            'console' => trim($console),
            'warnings' => $warnings,
            'durationMs' => (int) round((microtime(true) - $started) * 1000),
            'xp' => $passed ? (int) $found['lesson']['xp'] : 0,
        ];
    }

    /**
     * @param array<string, mixed> $test
     * @return array<string, mixed>
     */
    private function runTest(array $test, string $code, string $executable, string $runDirectory): array
    {
        $mode = (string) ($test['mode'] ?? 'output');
        $timeout = min(6, max(1, (int) ($test['timeout'] ?? self::DEFAULT_TIMEOUT)));

        return match ($mode) {
            'output' => $this->runOutputTest($test, $executable, $runDirectory, $timeout),
            'source' => $this->runSourceTest($test, $code),
            default => [
                'passed' => false,
                'message' => $this->t('Nieznany typ testu: ', 'Unknown test type: ') . $mode,
                'actual' => null,
                'expected' => null,
                'console' => '',
                'warnings' => [],
            ],
        };
    }

    /**
     * @param array<string, mixed> $test
     * @return array<string, mixed>
     */
    private function runOutputTest(array $test, string $executable, string $runDirectory, int $timeout): array
    {
        $run = CppCompiler::run($executable, (string) ($test['stdin'] ?? ''), $timeout);
        $stderr = $this->cleanStderr($run['stderr'], $runDirectory);

        if ($run['timedOut']) {
            return $this->failure(
                $this->t('Przekroczono limit czasu (', 'Time limit exceeded (') . $timeout . $this->t(' s). Sprawdź, czy nie ma nieskończonej pętli.', ' s). Check for an infinite loop.'),
                null,
                $test['expect'] ?? null,
                $stderr,
                []
            );
        }

        if ($run['truncated']) {
            return $this->failure($this->t('Program wygenerował zbyt dużo danych wyjściowych.', 'The program produced too much output.'), null, null, $stderr, []);
        }

        $actual = $this->normalizeOutput($run['stdout']);
        $expected = $this->normalizeOutput((string) ($test['expect'] ?? ''));
        $match = (string) ($test['match'] ?? 'exact');

        $passed = match ($match) {
            'contains' => str_contains($actual, $expected),
            'regex' => @preg_match($expected, $actual) === 1,
            default => $actual === $expected,
        };

        $expectedExit = isset($test['exitCode']) ? (int) $test['exitCode'] : 0;
        if ($expectedExit !== 0) {
            $passed = $passed && $run['exitCode'] === $expectedExit;
        }

        if ($run['exitCode'] !== 0 && $expectedExit === 0) {
            return $this->failure(
                $this->t('Program zakończył się kodem błędu (', 'The program exited with an error code (') . $run['exitCode'] . ').'
                . ($stderr !== '' ? "\n" . $stderr : ''),
                $actual,
                $expected,
                $stderr,
                []
            );
        }

        return [
            'passed' => $passed,
            'message' => $passed
                ? $this->t('Dane wyjściowe są poprawne.', 'The output is correct.')
                : $this->t('Program wypisał inny tekst niż oczekiwany.', 'The program printed different text than expected.'),
            'actual' => $actual,
            'expected' => $expected,
            'console' => $stderr,
            'warnings' => [],
            'match' => $match,
        ];
    }

    /**
     * @param array<string, mixed> $test
     * @return array<string, mixed>
     */
    private function runSourceTest(array $test, string $code): array
    {
        $pattern = (string) ($test['pattern'] ?? '');
        $result = @preg_match($pattern, $code);

        if ($result === false) {
            return $this->failure($this->t('Nieprawidłowy wzorzec testu źródłowego.', 'Invalid source test pattern.'), null, $pattern, '', []);
        }

        return [
            'passed' => $result === 1,
            'message' => $result === 1
                ? ((string) ($test['success'] ?? $this->t('Kod spełnia wymaganie.', 'The code meets the requirement.')))
                : ((string) ($test['message'] ?? $this->t('Kod nie spełnia wymagania.', 'The code does not meet the requirement.'))),
            'actual' => null,
            'expected' => null,
            'console' => '',
            'warnings' => [],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function runPlayground(string $code, string $stdin = '', string $standard = 'c++11'): array
    {
        $code = Sandbox::normalizeCode($code);
        if (trim($code) === '') {
            throw new \InvalidArgumentException($this->t('Edytor jest pusty.', 'The editor is empty.'));
        }
        if (strlen($code) > self::MAX_CODE_BYTES) {
            throw new \InvalidArgumentException($this->t('Kod jest zbyt długi (limit 60 kB).', 'The code is too long (60 kB limit).'));
        }

        $forbidden = Sandbox::forbiddenConstructs($code);
        if ($forbidden !== []) {
            throw new \InvalidArgumentException(
                $this->t('Kod zawiera niedozwolone konstrukcje: ', 'The code contains forbidden constructs: ') . implode(', ', $forbidden)
                . $this->t('. W tej piaskownicy nie uruchamiamy procesów ani połączeń sieciowych.', '. This sandbox does not run processes or network connections.')
            );
        }

        $runDirectory = Sandbox::makeRunDirectory();
        file_put_contents($runDirectory . DIRECTORY_SEPARATOR . 'main.cpp', $code);

        try {
            $compile = CppCompiler::compile($runDirectory, $standard, self::COMPILE_TIMEOUT);
            if (!$compile['success']) {
                return [
                    'compiled' => false,
                    'compileOutput' => $compile['output'],
                    'compileDurationMs' => $compile['durationMs'],
                    'standard' => $compile['standardLabel'],
                    'stdout' => '',
                    'stderr' => '',
                    'exitCode' => -1,
                    'timedOut' => false,
                    'truncated' => false,
                    'durationMs' => 0,
                ];
            }

            $run = CppCompiler::run($runDirectory . DIRECTORY_SEPARATOR . 'program.exe', $stdin, 4, 131072);

            return [
                'compiled' => true,
                'compileOutput' => $compile['output'],
                'compileDurationMs' => $compile['durationMs'],
                'standard' => $compile['standardLabel'],
                'stdout' => $this->normalizeOutput($run['stdout']),
                'stderr' => $this->cleanStderr($run['stderr'], $runDirectory),
                'exitCode' => $run['exitCode'],
                'timedOut' => $run['timedOut'],
                'truncated' => $run['truncated'],
                'durationMs' => $run['durationMs'],
            ];
        } finally {
            Sandbox::deleteDirectory($runDirectory);
        }
    }

    /**
     * @return list<string>
     */
    private function extractWarnings(string $output): array
    {
        $warnings = [];
        foreach (preg_split('/\r?\n/', $output) ?: [] as $line) {
            if (preg_match('/\bwarning\b/i', $line) === 1 && trim($line) !== '') {
                $warnings[] = trim($line);
            }
        }

        return array_slice(array_values(array_unique($warnings)), 0, 6);
    }

    /**
     * @param array<string, mixed> $test
     * @return array<string, mixed>
     */
    private function failure(string $message, mixed $actual = null, mixed $expected = null, string $console = '', array $warnings = []): array
    {
        return [
            'passed' => false,
            'message' => $message,
            'actual' => $actual,
            'expected' => $expected,
            'console' => $console,
            'warnings' => $warnings,
        ];
    }

    private function normalizeOutput(string $output): string
    {
        $output = str_replace(["\r\n", "\r"], "\n", $output);
        return rtrim($output);
    }

    private function cleanStderr(string $stderr, ?string $runDirectory = null): string
    {
        $stderr = $this->scrubPaths($stderr, $runDirectory);
        return trim(str_replace(["\r\n", "\r"], "\n", $stderr));
    }

    private function scrubPaths(string $text, ?string $runDirectory = null): string
    {
        if ($runDirectory !== null && $runDirectory !== '') {
            $windows = str_replace('/', '\\', $runDirectory);
            $unix = str_replace('\\', '/', $runDirectory);
            $text = str_replace(array_unique([
                $windows . '\\',
                $unix . '/',
                $runDirectory . '/',
                $windows,
                $unix,
                $runDirectory,
            ]), '', $text);
        }

        $pattern = '~(?:[A-Za-z]:)?[^\s"\'<>]*[\\\\/]runs[\\\\/][0-9]{8}-[0-9]{6}-[a-f0-9]{12}[\\\\/]~i';
        return preg_replace($pattern, '', $text) ?? $text;
    }
}
