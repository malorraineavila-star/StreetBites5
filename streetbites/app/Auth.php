<?php
declare(strict_types=1);
defined('SB_ROOT') || exit;

/**
 * Staff sign-in, the session and the anti-CSRF token.
 * Visitors may look at the pages (if config allows); only signed-in staff may change records.
 */
final class Auth
{
    private const TRIES = 5;          // wrong passwords before a pause
    private const PAUSE = 5 * 60;     // pause in seconds

    public static function start(): void
    {
        session_name('streetbites');
        session_set_cookie_params([
            'path' => '/',
            'httponly' => true,                                            // not readable by JavaScript
            'samesite' => 'Strict',                                        // never sent by other websites
            'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        ]);
        session_start();
        $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    }

    public static function check(): bool
    {
        return !empty($_SESSION['admin']);
    }

    public static function user(): string
    {
        return (string) ($_SESSION['admin'] ?? '');
    }

    public static function token(): string
    {
        return $_SESSION['csrf'];
    }

    public static function tokenOk(?string $token): bool
    {
        return is_string($token) && hash_equals($_SESSION['csrf'], $token);
    }

    public static function isLocal(): bool
    {
        return in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true);
    }

    /** Returns null when the sign-in worked, otherwise the reason. */
    public static function attempt(string $username, string $password): ?string
    {
        global $config;
        if (($_SESSION['wait_until'] ?? 0) > time()) {
            return 'Too many wrong tries. Wait 5 minutes, then try again.';
        }
        if ($config['admin_hash'] !== '') {
            $passwordOk = password_verify($password, $config['admin_hash']);
        } elseif (self::isLocal()) {
            $passwordOk = hash_equals($config['demo_password'], $password);   // only on your own computer
        } else {
            return 'No admin password is set on this server yet (README: "Admin password").';
        }
        if (!$passwordOk || !hash_equals($config['admin_user'], $username)) {
            $_SESSION['wrong'] = ($_SESSION['wrong'] ?? 0) + 1;
            if ($_SESSION['wrong'] >= self::TRIES) {
                $_SESSION['wrong'] = 0;
                $_SESSION['wait_until'] = time() + self::PAUSE;
            }
            return 'That username and password do not match.';
        }
        session_regenerate_id(true);
        $_SESSION['admin'] = $username;
        $_SESSION['wrong'] = 0;
        return null;
    }

    public static function logout(): void
    {
        $_SESSION = ['csrf' => bin2hex(random_bytes(32))];
        session_regenerate_id(true);
    }

    /** For pages: when the site is private (config public_view = false), guests go to the login page. */
    public static function guardPage(): void
    {
        global $config;
        if (!$config['public_view'] && !self::check()) {
            Request::redirect('login.php');
        }
    }
}
