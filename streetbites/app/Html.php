<?php
declare(strict_types=1);
defined('SB_ROOT') || exit;

/** Formatting for the templates in views/. Html::e() must wrap every value from the database (stops XSS). */
final class Html
{
    public static function e($value): string
    {
        return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    public static function peso($amount): string
    {
        return '₱' . number_format((float) $amount, 2);
    }

    public static function date(?string $date, string $format = 'M j, Y'): string
    {
        return $date ? date($format, strtotime($date)) : '';
    }

    /** A sticker label for a status. The word is always written, so color is never the only clue. */
    public static function badge(?string $status): string
    {
        $status = $status ?: 'Not shipped';
        $key = strtolower(preg_replace('/[^A-Za-z]/', '', $status));
        return '<span class="badge badge-' . self::e($key) . '">' . self::e($status) . '</span>';
    }

    /** Data for a button that opens a form pop-up (read by assets/sb.js). */
    public static function record(array $values): string
    {
        return self::e(json_encode($values, JSON_UNESCAPED_UNICODE));
    }

    /** CSS/JS file link with its change time, so browsers always load the newest version. */
    public static function asset(string $path): string
    {
        $file = SB_ROOT . '/assets/' . $path;
        return 'assets/' . $path . (is_file($file) ? '?v=' . filemtime($file) : '');
    }

    public static function plural(int $count, string $one, string $many): string
    {
        return $count . ' ' . ($count === 1 ? $one : $many);
    }
}
