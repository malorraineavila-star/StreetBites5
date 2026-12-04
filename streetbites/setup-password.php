<?php
declare(strict_types=1);
/*
 * Turns the admin password you choose into a hash for config.php ('admin_hash').
 * Nothing is saved here. The page switches itself off once admin_hash is filled in.
 */
require __DIR__ . '/app/bootstrap.php';

$line = null;
$problem = null;
$locked = $config['admin_hash'] !== '';
if (!$locked && Request::isPost()) {
    $password = (string) ($_POST['password'] ?? '');
    if (!Auth::tokenOk($_POST['_token'] ?? null)) {
        $problem = 'The form expired. Try again.';
    } elseif (strlen($password) < 8) {
        $problem = 'Use at least 8 characters.';
    } elseif ($password !== (string) ($_POST['repeat'] ?? '')) {
        $problem = 'The two passwords do not match.';
    } else {
        $line = "'admin_hash' => '" . password_hash($password, PASSWORD_DEFAULT) . "',";
    }
}
View::page('setup', ['title' => 'Admin password', 'line' => $line, 'problem' => $problem, 'locked' => $locked], 'bare');
