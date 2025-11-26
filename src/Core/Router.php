<?php

declare(strict_types=1);

namespace BlackNova\Core;

class Router
{
    private array $routes = [];
    private Application $app;

    public function __construct(Application $app)
    {
        $this->app = $app;
    }

    public function get(string $path, callable|array $handler): void
    {
        $this->addRoute('GET', $path, $handler);
    }

    public function post(string $path, callable|array $handler): void
    {
        $this->addRoute('POST', $path, $handler);
    }

    private function addRoute(string $method, string $path, callable|array $handler): void
    {
        $this->routes[] = [
            'method' => $method,
            'path' => $path,
            'handler' => $handler,
            'pattern' => $this->compilePattern($path)
        ];
    }

    public function dispatch(Request $request): Response
    {
        foreach ($this->routes as $route) {
            if ($route['method'] !== $request->method) {
                continue;
            }

            if (preg_match($route['pattern'], $request->uri, $matches)) {
                array_shift($matches);
                return $this->callHandler($route['handler'], $request, $matches);
            }
        }

        return Response::html('<h1>404 Not Found</h1>', 404);
    }

    private function compilePattern(string $path): string
    {
        $pattern = preg_replace('/\{(\w+)\}/', '([^/]+)', $path);
        return '#^' . $pattern . '$#';
    }

    private function callHandler(callable|array $handler, Request $request, array $params): Response
    {
        if (is_array($handler)) {
            [$controllerClass, $method] = $handler;
            $controller = new $controllerClass($this->app);
            return $controller->$method($request, ...$params);
        }

        return $handler($request, ...$params);
    }
}
