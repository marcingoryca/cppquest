<?php

declare(strict_types=1);

/**
 * CppQuest bootstrap.
 *
 * A deliberately tiny, dependency-free application layer. The public site is a
 * single-page app and the API is served by public/api.php.
 */

define('CQ_ROOT', dirname(__DIR__));
define('CQ_APP', CQ_ROOT . '/app');
define('CQ_CONTENT', CQ_ROOT . '/content');
define('CQ_STORAGE', CQ_ROOT . '/storage');
define('CQ_RUNS', CQ_STORAGE . '/runs');
define('CQ_LOGS', CQ_STORAGE . '/logs');

foreach ([CQ_STORAGE, CQ_RUNS, CQ_LOGS] as $directory) {
    if (!is_dir($directory)) {
        @mkdir($directory, 0775, true);
    }
}

date_default_timezone_set('Europe/Warsaw');
mb_internal_encoding('UTF-8');

$isCli = PHP_SAPI === 'cli';
ini_set('display_errors', $isCli ? '1' : '0');
ini_set('log_errors', '1');
ini_set('error_log', CQ_LOGS . '/php-error.log');
error_reporting(E_ALL);

spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $relative = substr($class, strlen($prefix));
    $path = CQ_APP . '/' . str_replace('\\', '/', $relative) . '.php';

    if (is_file($path)) {
        require $path;
    }
});
