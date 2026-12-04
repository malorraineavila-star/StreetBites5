<?php
declare(strict_types=1);
defined('SB_ROOT') || exit;

/** Small helpers for reading the request and answering it. */
final class Request
{
    public static function isPost(): bool
    {
        return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
    }

    /** True when assets/sb.js sent the form (it asks for a JSON answer). */
    public static function wantsJson(): bool
    {
        return ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'fetch';
    }

    public static function json(array $data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    public static function redirect(string $url): void
    {
        header('Location: ' . $url);
        exit;
    }

    /** A positive whole number from the address bar, e.g. order.php?id=101 */
    public static function id(string $name = 'id'): int
    {
        $value = $_GET[$name] ?? '';
        return is_string($value) && ctype_digit($value) ? (int) $value : 0;
    }

    /** One-time message shown on the next page. */
    public static function flash(string $type, string $text): void
    {
        $_SESSION['flash'] = ['type' => $type, 'text' => $text];
    }

    public static function takeFlash(): ?array
    {
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        return $flash;
    }
}
