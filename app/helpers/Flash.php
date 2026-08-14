<?php
declare(strict_types=1);

/**
 * One-shot, post-redirect-get flash messages. Rendered once by
 * layouts/header.php via consume(), which clears them from the session.
 */
final class Flash
{
    private const SESSION_KEY = 'flash';

    public static function success(string $message): void
    {
        self::add('success', $message);
    }

    public static function error(string $message): void
    {
        self::add('danger', $message);
    }

    public static function info(string $message): void
    {
        self::add('info', $message);
    }

    /**
     * @return array<int, array{type: string, message: string}>
     */
    public static function consume(): array
    {
        $messages = $_SESSION[self::SESSION_KEY] ?? [];
        unset($_SESSION[self::SESSION_KEY]);

        return $messages;
    }

    private static function add(string $type, string $message): void
    {
        $_SESSION[self::SESSION_KEY][] = ['type' => $type, 'message' => $message];
    }

    private function __construct()
    {
    }
}
