<?php
declare(strict_types=1);
defined('SB_ROOT') || exit;

/**
 * Shows a template from views/ inside a layout.
 *   View::page('orders', ['orders' => $orders, 'title' => 'Orders']);
 * The template's HTML becomes $content in views/layout.php (or views/bare.php for login pages).
 */
final class View
{
    public static function page(string $template, array $data = [], string $layout = 'layout'): void
    {
        global $config;   // the layout shows the database name
        $data['flash'] = Request::takeFlash();
        extract($data, EXTR_SKIP);
        ob_start();
        require SB_ROOT . '/views/' . $template . '.php';
        $content = ob_get_clean();
        require SB_ROOT . '/views/' . $layout . '.php';
        exit;
    }
}
