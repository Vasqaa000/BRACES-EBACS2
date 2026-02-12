<?php
/**
 * Router script for PHP built-in web server.
 * Ensures all requests (except real files) go through index.php.
 * Usage: php -S localhost:8000 -t public public/router.php
 */

$logDir = __DIR__ . '/../storage/logs';
$webLog = $logDir . '/web.log';
$phpErrorLog = $logDir . '/php_errors.log';

// Ensure log directory exists and is writable
if (!is_dir($logDir)) {
    @mkdir($logDir, 0755, true);
}

// --- Health check: no app bootstrap, so we can test if the server responds at all ---
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if ($uri === '/health' || $uri === '/health.php' || $uri === '/ping') {
    header('Content-Type: text/plain; charset=utf-8');
    header('HTTP/1.1 200 OK');
    echo 'OK';
    exit;
}

// --- Enable error display and file logging for debugging ---
error_reporting(E_ALL);
ini_set('display_errors', '1');
ini_set('log_errors', '1');
if (is_writable($logDir)) {
    ini_set('error_log', $phpErrorLog);
}

// Log each request start (helps confirm requests reach the router)
if (is_writable($logDir)) {
    $reqLine = date('Y-m-d H:i:s') . ' REQUEST ' . $_SERVER['REQUEST_METHOD'] . ' ' . $uri . "\n";
    @file_put_contents($webLog, $reqLine, FILE_APPEND | LOCK_EX);
}

// Catch fatal errors and log them
register_shutdown_function(function () use ($webLog, $logDir) {
    $err = error_get_last();
    if ($err && in_array($err['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR], true) && is_writable($logDir)) {
        $line = date('Y-m-d H:i:s') . ' FATAL ' . $err['type'] . ' ' . $err['message'] . ' in ' . $err['file'] . ' on line ' . $err['line'] . "\n";
        @file_put_contents($webLog, $line, FILE_APPEND | LOCK_EX);
    }
});

// Serve existing files (assets, uploads, etc.) as static
$file = __DIR__ . $uri;
if ($uri !== '/' && $uri !== '' && file_exists($file) && is_file($file)) {
    return false;
}

// Run the app and catch any exception so we don't get a blank page
try {
    require __DIR__ . '/index.php';
    return true;
} catch (Throwable $e) {
    if (is_writable($logDir)) {
        $line = date('Y-m-d H:i:s') . ' EXCEPTION ' . $e->getMessage() . "\n  " . $e->getFile() . ':' . $e->getLine() . "\n  " . $e->getTraceAsString() . "\n";
        @file_put_contents($webLog, $line, FILE_APPEND | LOCK_EX);
    }
    header('Content-Type: text/html; charset=utf-8');
    header('HTTP/1.1 500 Internal Server Error');
    echo '<!DOCTYPE html><html><head><title>Error</title></head><body>';
    echo '<h1>Application Error</h1>';
    echo '<pre>' . htmlspecialchars($e->getMessage()) . '</pre>';
    echo '<p>File: ' . htmlspecialchars($e->getFile()) . ' (line ' . $e->getLine() . ')</p>';
    echo '<pre>' . htmlspecialchars($e->getTraceAsString()) . '</pre>';
    echo '<p>Check <code>storage/logs/web.log</code> and <code>storage/logs/php_errors.log</code> for details.</p>';
    echo '</body></html>';
    return true;
}
