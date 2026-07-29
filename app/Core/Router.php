<?php
namespace App\Core;

class Router
{
    private array $routes = [];
    private array $params = [];

    public function get(string $path, $handler, array $middleware = []): self
    {
        return $this->add('GET', $path, $handler, $middleware);
    }

    public function post(string $path, $handler, array $middleware = []): self
    {
        return $this->add('POST', $path, $handler, $middleware);
    }

    public function add(string $method, string $path, $handler, array $middleware = []): self
    {
        $this->routes[] = compact('method', 'path', 'handler', 'middleware');
        return $this;
    }

    public function dispatch(string $uri, string $method): void
    {
        $uri = parse_url($uri, PHP_URL_PATH) ?: '/';
        $uri = rawurldecode($uri);

        // Remove base path
        $base = rtrim(BASE_URL, '/');
        if ($base && str_starts_with($uri, $base)) {
            $uri = substr($uri, strlen($base)) ?: '/';
        }

        $uri = '/' . trim($uri, '/');
        if ($uri !== '/') {
            $uri = rtrim($uri, '/');
        }

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }

            $pattern = preg_replace('/\{([a-zA-Z_]+)\}/', '([^/]+)', $route['path']);
            $pattern = '#^' . $pattern . '$#';

            if (preg_match($pattern, $uri, $matches)) {
                array_shift($matches);
                preg_match_all('/\{([a-zA-Z_]+)\}/', $route['path'], $keys);
                $this->params = [];
                foreach ($keys[1] as $i => $key) {
                    $this->params[$key] = $matches[$i] ?? null;
                }

                foreach ($route['middleware'] as $mw) {
                    $mwClass = "App\\Middleware\\{$mw}";
                    if (class_exists($mwClass)) {
                        $result = (new $mwClass())->handle($this->params);
                        if ($result === false) {
                            return;
                        }
                    }
                }

                $this->invoke($route['handler'], $this->params);
                return;
            }
        }

        http_response_code(404);
        view('errors/404', ['title' => 'Página não encontrada']);
    }

    private function invoke($handler, array $params): void
    {
        if (is_callable($handler)) {
            call_user_func_array($handler, $params);
            return;
        }

        if (is_string($handler) && str_contains($handler, '@')) {
            [$controller, $method] = explode('@', $handler);
            $class = "App\\Controllers\\{$controller}";
            if (!class_exists($class)) {
                throw new \RuntimeException("Controller {$class} não encontrado.");
            }
            $instance = new $class();
            call_user_func_array([$instance, $method], $params);
        }
    }

    public function params(): array
    {
        return $this->params;
    }
}
