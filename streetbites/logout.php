<?php
declare(strict_types=1);
/* Log out. Only a POST with the token works, so a link on another site cannot log you out. */
require __DIR__ . '/app/bootstrap.php';
if (Request::isPost() && Auth::tokenOk($_POST['_token'] ?? null)) {
    Auth::logout();
    Request::flash('ok', 'Logged out. See you!');
}
Request::redirect('index.php');
