<?php
declare(strict_types=1);

/*
 * Every pop-up form is sent here by assets/sb.js.
 *   action = "<table>.save" or "<table>.delete", e.g. "item.save"
 * 1. Only POST, only for a logged-in admin, only with the right token (CSRF protection)
 * 2. The table class in app/Tables/ checks the rules and saves
 * 3. The answer is JSON: {ok, message, errors, goTo}
 */
require __DIR__ . '/app/bootstrap.php';

$tables = [
    'category' => Categories::class,
    'address' => Addresses::class,
    'customer' => Customers::class,
    'item' => Items::class,
    'order' => Orders::class,
    'detail' => OrderDetails::class,
    'payment' => Payments::class,
    'shipment' => Shipments::class,
];

function answer(Result $result, int $status = 200): void
{
    if ($result->ok) {
        Request::flash('ok', $result->message);
    }
    if (Request::wantsJson()) {
        Request::json($result->toArray(), $status);
    }
    // Sent without JavaScript: go back to the page and show the message there.
    if (!$result->ok) {
        Request::flash('bad', trim($result->message . ' ' . implode(' ', $result->errors)));
    }
    $back = (string) ($_POST['back'] ?? '');
    $safe = preg_match('/^[a-z-]+\.php(\?[A-Za-z0-9=&_%.-]*)?$/', $back) ? $back : 'index.php';
    Request::redirect($result->goTo ?? $safe);
}

if (!Request::isPost()) {
    answer(Result::no('Forms must be sent with POST.'), 405);
}
if (!Auth::check()) {
    if (!Request::wantsJson()) {
        Request::redirect('login.php');
    }
    answer(Result::no('Please log in as admin first.'), 401);
}
if (!Auth::tokenOk($_POST['_token'] ?? null)) {
    answer(Result::no('This form expired. Reload the page and try again.'), 400);
}
[$table, $verb] = array_pad(explode('.', (string) ($_POST['action'] ?? ''), 2), 2, '');
if (!isset($tables[$table]) || !in_array($verb, ['save', 'delete'], true)) {
    answer(Result::no('Unknown action.'), 400);
}

$handler = new $tables[$table]();
$result = $verb === 'save' ? $handler->save(new Form($_POST)) : $handler->delete(new Form($_POST));
answer($result);   // rule problems are a normal answer (ok: false), not an HTTP error
