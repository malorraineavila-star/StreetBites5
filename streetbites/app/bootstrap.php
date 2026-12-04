<?php
declare(strict_types=1);

/*
 * Every page starts with: require __DIR__ . '/app/bootstrap.php';
 * It loads the classes, the config, the session and the error page.
 */

const SB_ROOT = __DIR__ . '/..';

// Load a class the first time it is used: Database -> app/Database.php, Orders -> app/Tables/Orders.php
spl_autoload_register(function (string $class): void {
    foreach ([__DIR__ . '/' . $class . '.php', __DIR__ . '/Tables/' . $class . '.php'] as $file) {
        if (is_file($file)) {
            require $file;
            return;
        }
    }
});

$config = require (is_file(SB_ROOT . '/config.php') ? SB_ROOT . '/config.php' : SB_ROOT . '/config.example.php');

date_default_timezone_set('Asia/Manila');
ini_set('display_errors', '0');
error_reporting(E_ALL);

set_exception_handler(function (Throwable $error) use ($config): void {
    error_log('StreetBites: ' . $error->getMessage() . ' @ ' . $error->getFile() . ':' . $error->getLine());
    $mysqlCode = $error instanceof PDOException ? (int) ($error->errorInfo[1] ?? $error->getCode()) : 0;
    $problem = 'Something broke on our side. Go back and try again.';
    if (in_array($mysqlCode, [1044, 1045, 1049, 2002, 2005, 2054], true)) {
        $problem = 'Cannot reach the database. Check that MySQL is running and that config.php has the right database name, user and password.';
    } elseif ($mysqlCode === 1146) {
        $problem = 'The tables are missing. Import database/01_schema.sql and 02_sample_data.sql in phpMyAdmin.';
    }
    http_response_code(500);
    if (Request::wantsJson()) {
        Request::json(['ok' => false, 'message' => $problem]);
    }
    View::page('error', ['title' => 'Oops', 'problem' => $problem], 'bare');
});

Database::connect($config);
Auth::start();
