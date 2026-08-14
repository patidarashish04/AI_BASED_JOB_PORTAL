<?php
declare(strict_types=1);

/**
 * Session-based auth guard. Roles: 'admin' | 'job_seeker' | 'recruiter'.
 */
final class Auth
{
    private const SESSION_KEY = 'auth';

    public static function login(string $role, array $identity): void
    {
        session_regenerate_id(true);

        $_SESSION[self::SESSION_KEY] = [
            'role' => $role,
            'id'   => (int) $identity['id'],
            'name' => (string) $identity['name'],
        ];
    }

    public static function logout(): void
    {
        unset($_SESSION[self::SESSION_KEY]);
    }

    public static function check(): bool
    {
        return isset($_SESSION[self::SESSION_KEY]);
    }

    public static function role(): ?string
    {
        return $_SESSION[self::SESSION_KEY]['role'] ?? null;
    }

    public static function id(): ?int
    {
        return $_SESSION[self::SESSION_KEY]['id'] ?? null;
    }

    public static function name(): ?string
    {
        return $_SESSION[self::SESSION_KEY]['name'] ?? null;
    }

    /**
     * Redirects to login when the current session does not match $role.
     */
    public static function requireRole(string $role, string $redirectTo = 'auth/login'): void
    {
        if (self::role() !== $role) {
            header('Location: ' . BASE_URL . ltrim($redirectTo, '/'));
            exit;
        }
    }

    private function __construct()
    {
    }
}
