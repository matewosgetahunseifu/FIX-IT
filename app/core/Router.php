<?php
declare(strict_types=1);

final class Router
{
    private array $routes = [];

    public function get(string $path, callable $action, array $middleware = []): void
    {
        $this->routes[$path]['GET'] = [$action, $middleware];
    }

    public function post(string $path, callable $action, array $middleware = []): void
    {
        $this->routes[$path]['POST'] = [$action, $middleware];
    }

    public function dispatch(string $method, string $uri, string $script): void
    {
        $path = rawurldecode((string) parse_url($uri, PHP_URL_PATH));
        $base = rtrim(str_replace('\\', '/', dirname($script)), '/');
        if ($base !== '' && str_starts_with($path, $base)) {
            $path = substr($path, strlen($base));
        }
        if (str_starts_with($path, '/index.php')) {
            $path = substr($path, strlen('/index.php'));
        }
        $path = '/' . trim($path, '/');

        if (!isset($this->routes[$path])) {
            abort(404, 'Page not found.');
            return;
        }
        $action = $this->routes[$path][$method === 'HEAD' ? 'GET' : $method] ?? null;
        if ($action === null) {
            abort(405, 'Method not allowed.');
            return;
        }
        if ($method === 'POST' && !Csrf::check($_POST['csrf_token'] ?? null)) {
            abort(403, 'Your form expired. Reload the page and try again.');
            return;
        }
        [$handler, $middleware] = $action;
        foreach ($middleware as $guard) {
            if (!$guard()) {
                return;
            }
        }
        $handler();
    }
}
