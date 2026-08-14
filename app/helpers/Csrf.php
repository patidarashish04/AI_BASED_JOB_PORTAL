<?php
declare(strict_types=1);

/**
 * CSRF token generation/validation for all state-changing forms.
 * Usage in a view:   <input type="hidden" name="csrf_token" value="<?= Csrf::token() ?>">
 * Usage in a POST handler: Csrf::verify($_POST['csrf_token'] ?? '');
 */
final class Csrf
{
    private const SESSION_KEY = 'csrf_token';

    public static function token(): string
    {
        if (empty($_SESSION[self::SESSION_KEY])) {
            $_SESSION[self::SESSION_KEY] = bin2hex(random_bytes(32));
        }

        return $_SESSION[self::SESSION_KEY];
    }

    public static function verify(string $token): bool
    {
        $stored = $_SESSION[self::SESSION_KEY] ?? '';

        if ($stored === '' || $token === '') {
            return false;
        }

        return hash_equals($stored, $token);
    }

    private function __construct()
    {
    }
}
