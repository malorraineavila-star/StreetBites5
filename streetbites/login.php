<?php
declare(strict_types=1);
/* Admin login. 5 wrong tries pause the form for 5 minutes (app/Auth.php). */
require __DIR__ . '/app/bootstrap.php';

if (Auth::check()) {
    Request::redirect('index.php');
}
$problem = null;
$username = '';
if (Request::isPost()) {
    $username = trim((string) ($_POST['username'] ?? ''));
    $problem = Auth::tokenOk($_POST['_token'] ?? null)
        ? Auth::attempt($username, (string) ($_POST['password'] ?? ''))
        : 'The form expired. Try again.';
    if ($problem === null) {
        Request::flash('ok', "Hey $username! You can edit records now.");
        Request::redirect('index.php');
    }
}
View::page('login', ['title' => 'Admin login', 'problem' => $problem, 'username' => $username,
    'demo' => $config['admin_hash'] === '' && Auth::isLocal() ? $config['demo_password'] : null], 'bare');
