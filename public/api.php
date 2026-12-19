<?php

declare(strict_types=1);

require dirname(__DIR__) . '/app/bootstrap.php';

use App\CppCompiler;
use App\Curriculum;
use App\ExerciseRunner;
use App\Lang;

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, max-age=0');
header('X-Content-Type-Options: nosniff');

Lang::set((string) ($_GET['lang'] ?? 'pl'));

$action = (string) ($_GET['action'] ?? '');

try {
    switch ($action) {
        case 'bootstrap':
            $compiler = null;
            try {
                $compiler = CppCompiler::info();
            } catch (\Throwable $exception) {
                $compiler = ['id' => 'none', 'name' => Lang::t('Brak kompilatora', 'No compiler'), 'version' => '', 'standard' => 'C++11'];
            }

            respond([
                'ok' => true,
                'curriculum' => Curriculum::publicData(),
                'server' => [
                    'compiler' => $compiler,
                    'time' => date(DATE_ATOM),
                ],
            ]);
            break;

        case 'run':
            requireMethod('POST');
            $payload = jsonInput();
            $exerciseId = trim((string) ($payload['exerciseId'] ?? ''));
            $code = (string) ($payload['code'] ?? '');

            if ($exerciseId === '') {
                fail(Lang::t('Brak identyfikatora zadania.', 'Missing exercise identifier.'), 422);
            }
            if (trim($code) === '') {
                fail(Lang::t('Napisz trochę kodu, zanim uruchomisz testy.', 'Write some code before running the tests.'), 422);
            }

            $runner = new ExerciseRunner(Lang::get());
            respond(['ok' => true, 'result' => $runner->runExercise($exerciseId, $code)]);
            break;

        case 'playground':
            requireMethod('POST');
            $payload = jsonInput();
            $code = (string) ($payload['code'] ?? '');
            $stdin = (string) ($payload['stdin'] ?? '');
            $standard = (string) ($payload['standard'] ?? 'c++11');
            if (trim($code) === '') {
                fail(Lang::t('Edytor jest pusty.', 'The editor is empty.'), 422);
            }

            $runner = new ExerciseRunner(Lang::get());
            respond(['ok' => true, 'result' => $runner->runPlayground($code, $stdin, $standard)]);
            break;

        case 'solution':
            $exerciseId = trim((string) ($_GET['id'] ?? ''));
            if ($exerciseId === '') {
                fail(Lang::t('Brak identyfikatora zadania.', 'Missing exercise identifier.'), 422);
            }

            $solution = Curriculum::solutionPayload($exerciseId);
            if ($solution === null) {
                fail(Lang::t('Nie znaleziono rozwiązania.', 'No solution was found.'), 404);
            }

            respond(['ok' => true, 'solution' => $solution]);
            break;

        case 'health':
            $compiler = null;
            try {
                $compiler = CppCompiler::info();
            } catch (\Throwable $exception) {
                $compiler = ['id' => 'none'];
                if ((bool) ($_GET['debug'] ?? false)) {
                    $compiler['error'] = $exception->getMessage();
                }
            }

            respond([
                'ok' => true,
                'compiler' => $compiler,
                'content' => Curriculum::publicData()['totals'],
            ]);
            break;

        default:
            fail(Lang::t('Nieznana akcja API.', 'Unknown API action.'), 404);
    }
} catch (\InvalidArgumentException $exception) {
    fail($exception->getMessage(), 422);
} catch (\Throwable $exception) {
    error_log('[CppQuest] ' . $exception::class . ': ' . $exception->getMessage() . ' w ' . $exception->getFile() . ':' . $exception->getLine());
    fail(
        PHP_SAPI === 'cli' || (bool) ($_GET['debug'] ?? false)
            ? $exception->getMessage()
            : Lang::t('Serwer napotkał błąd podczas wykonywania operacji.', 'The server encountered an error while performing the operation.'),
        500
    );
}

/**
 * @param array<string, mixed> $data
 */
function respond(array $data, int $status = 200): never
{
    http_response_code($status);
    echo json_encode(
        $data,
        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE | JSON_PARTIAL_OUTPUT_ON_ERROR
    );
    exit;
}

function fail(string $message, int $status): never
{
    respond(['ok' => false, 'error' => $message], $status);
}

function requireMethod(string $method): void
{
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== $method) {
        header('Allow: ' . $method);
        fail(Lang::t('Ta akcja wymaga metody ', 'This action requires the ') . $method . Lang::t('.', ' method.'), 405);
    }
}

/**
 * @return array<string, mixed>
 */
function jsonInput(): array
{
    $length = (int) ($_SERVER['CONTENT_LENGTH'] ?? 0);
    if ($length > 400000) {
        fail(Lang::t('Żądanie jest zbyt duże.', 'The request is too large.'), 413);
    }

    $raw = file_get_contents('php://input');
    if ($raw === false || trim($raw) === '') {
        fail(Lang::t('Puste żądanie.', 'Empty request.'), 422);
    }

    try {
        $data = json_decode($raw, true, 512, JSON_THROW_ON_ERROR);
    } catch (\JsonException) {
        fail(Lang::t('Nieprawidłowy JSON w żądaniu.', 'Invalid JSON in the request.'), 422);
    }

    if (!is_array($data)) {
        fail(Lang::t('Żądanie musi być obiektem JSON.', 'The request must be a JSON object.'), 422);
    }

    return $data;
}
