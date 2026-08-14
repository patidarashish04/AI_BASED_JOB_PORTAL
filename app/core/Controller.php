<?php
declare(strict_types=1);

/**
 * Base controller. All controllers under app/controllers extend this.
 */
abstract class Controller
{
    protected function model(string $model): object
    {
        require_once APP_PATH . '/models/' . $model . '.php';
        return new $model();
    }

    protected function view(string $view, array $data = []): void
    {
        $viewFile = APP_PATH . '/views/' . $view . '.php';

        if (!is_file($viewFile)) {
            http_response_code(500);
            error_log("[Controller] Missing view: {$view}");
            echo 'View not found.';
            return;
        }

        extract($data, EXTR_SKIP);
        require APP_PATH . '/views/' . $view . '.php';
    }

    protected function redirect(string $path): void
    {
        header('Location: ' . BASE_URL . ltrim($path, '/'));
        exit;
    }

    protected function input(string $key, mixed $default = null): mixed
    {
        return $_POST[$key] ?? $_GET[$key] ?? $default;
    }

    protected function isPost(): bool
    {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }
}
