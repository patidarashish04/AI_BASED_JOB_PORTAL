<?php
declare(strict_types=1);

/**
 * Front controller / router.
 *
 * Expects requests as public/index.php?url=controller/method/param1/param2
 * (rewritten from clean URLs by public/.htaccess).
 */
final class App
{
    private object $controller;
    private string $method = 'index';
    private array $params = [];

    public function __construct()
    {
        $segments = $this->parseUrl();

        $controllerName = 'HomeController';
        if (!empty($segments[0])) {
            $candidate = ucfirst(strtolower($segments[0])) . 'Controller';
            if (is_file(APP_PATH . '/controllers/' . $candidate . '.php')) {
                $controllerName = $candidate;
                array_shift($segments);
            }
        }

        require_once APP_PATH . '/controllers/' . $controllerName . '.php';
        $this->controller = new $controllerName();

        if (!empty($segments[0]) && method_exists($this->controller, $segments[0]) && $segments[0][0] !== '_') {
            $this->method = array_shift($segments);
        }

        $this->params = array_values($segments);
    }

    public function run(): void
    {
        if (!is_callable([$this->controller, $this->method])) {
            http_response_code(404);
            echo '404 Not Found';
            return;
        }

        try {
            call_user_func_array([$this->controller, $this->method], $this->params);
        } catch (ArgumentCountError|TypeError $e) {
            // Most likely a route param the target method requires (e.g. a
            // required {id}) was missing or malformed in the URL. Logged so a
            // genuine internal type bug isn't silently mistaken for a bad request.
            error_log('[App] Dispatch failed for ' . get_class($this->controller) . '::' . $this->method . '(): ' . $e->getMessage());
            http_response_code(400);
            echo '400 Bad Request';
        }
    }

    private function parseUrl(): array
    {
        if (empty($_GET['url'])) {
            return [];
        }

        $url = filter_var(rtrim($_GET['url'], '/'), FILTER_SANITIZE_URL);

        return $url === '' ? [] : explode('/', $url);
    }
}
