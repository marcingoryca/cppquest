<?php

declare(strict_types=1);

/**
 * Waliduje cały program nauczania: unikalność identyfikatorów, kompletność
 * treści oraz to, czy rozwiązania przechodzą testy, a kod startowy się kompiluje.
 *
 * Użycie: php scripts/validate.php [--module=id]
 */

require dirname(__DIR__) . '/app/bootstrap.php';

use App\Curriculum;
use App\ExerciseRunner;

$onlyModule = null;
foreach ($argv as $argument) {
    if (str_starts_with($argument, '--module=')) {
        $onlyModule = substr($argument, 9);
    }
}

$modules = Curriculum::modules();
$runner = new ExerciseRunner();

$lessonIds = [];
$errors = 0;
$warnings = 0;
$checked = 0;
$started = microtime(true);

echo "CppQuest — walidacja programu nauczania\n";
echo str_repeat('=', 44) . "\n";

foreach ($modules as $module) {
    if ($onlyModule !== null && $module['id'] !== $onlyModule) {
        continue;
    }

    foreach ($module['lessons'] as $lesson) {
        $checked++;
        $label = $lesson['id'];

        foreach (['title', 'summary', 'content', 'exercise', 'objectives'] as $field) {
            if (empty($lesson[$field])) {
                echo "FAIL $label — brak pola $field\n";
                $errors++;
                continue 2;
            }
        }

        if (isset($lessonIds[$lesson['id']])) {
            echo "FAIL $label — powtórzony identyfikator lekcji\n";
            $errors++;
            continue;
        }
        $lessonIds[$lesson['id']] = true;

        $exercise = $lesson['exercise'];
        foreach (['prompt', 'instructions', 'starterCode', 'solution', 'tests'] as $field) {
            if (empty($exercise[$field])) {
                echo "FAIL $label — brak pola exercise.$field\n";
                $errors++;
                continue 2;
            }
        }

        if (count($exercise['tests']) < 2) {
            echo "FAIL $label — zadanie powinno mieć co najmniej 2 testy\n";
            $errors++;
            continue;
        }

        if (!isset($exercise['solution'])) {
            echo "FAIL $label — brak rozwiązania\n";
            $errors++;
            continue;
        }

        try {
            $solutionResult = $runner->runExercise($exercise['id'] ?? $lesson['id'], (string) $exercise['solution']);
        } catch (Throwable $exception) {
            echo "FAIL $label — wyjątek: {$exception->getMessage()}\n";
            $errors++;
            continue;
        }

        if (!$solutionResult['passed']) {
            $errors++;
            echo "FAIL $label — rozwiązanie nie przechodzi testów\n";
            if (!($solutionResult['compiled'] ?? false)) {
                echo '  kompilacja: ' . trim((string) ($solutionResult['compile']['output'] ?? '')) . "\n";
            }
            foreach (($solutionResult['tests'] ?? []) as $test) {
                if (!$test['passed']) {
                    echo '  ✗ ' . ($test['name'] ?? '') . ': ' . ($test['message'] ?? '') . "\n";
                    if (($test['actual'] ?? null) !== null || ($test['expected'] ?? null) !== null) {
                        echo '    otrzymano: ' . var_export($test['actual'], true) . "\n";
                        echo '    oczekiwano: ' . var_export($test['expected'], true) . "\n";
                    }
                }
            }
            continue;
        }

        try {
            $starterResult = $runner->runExercise($exercise['id'] ?? $lesson['id'], (string) $exercise['starterCode']);
        } catch (Throwable $exception) {
            echo "FAIL $label — kod startowy rzuca wyjątek: {$exception->getMessage()}\n";
            $errors++;
            continue;
        }

        if (!($starterResult['compiled'] ?? false)) {
            echo "FAIL $label — kod startowy się nie kompiluje\n";
            echo '  ' . trim((string) ($starterResult['compile']['output'] ?? '')) . "\n";
            $errors++;
            continue;
        }

        if ($starterResult['passed']) {
            echo "WARN $label — kod startowy przechodzi wszystkie testy (zadanie jest zbyt łatwe)\n";
            $warnings++;
        }

        echo 'OK   ' . str_pad($label, 26) . ' ' . count($exercise['tests']) . " testów\n";
    }
}

$elapsed = round(microtime(true) - $started, 2);
$totals = Curriculum::publicData()['totals'];

echo str_repeat('-', 44) . "\n";
echo "Moduły: {$totals['modules']} · lekcje: {$totals['lessons']} · XP: {$totals['xp']}\n";
echo "Sprawdzone: $checked · błędy: $errors · ostrzeżenia: $warnings · czas: {$elapsed}s\n";
exit($errors > 0 ? 1 : 0);
