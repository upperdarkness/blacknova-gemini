<?php

declare(strict_types=1);

namespace BlackNova\Core;

class Application
{
    private string $basePath;
    private Config $config;
    private Database $db;
    private Router $router;

    public function __construct(string $basePath)
    {
        $this->basePath = $basePath;
        $this->config = new Config($basePath);
        $this->db = new Database($this->config);
        $this->router = new Router($this);

        $this->registerRoutes();
    }

    public function handle(Request $request): Response
    {
        try {
            return $this->router->dispatch($request);
        } catch (\Exception $e) {
            return $this->handleException($e);
        }
    }

    public function getDatabase(): Database
    {
        return $this->db;
    }

    public function getConfig(): Config
    {
        return $this->config;
    }

    private function registerRoutes(): void
    {
        require $this->basePath . '/routes/web.php';
    }

    private function handleException(\Exception $e): Response
    {
        if ($this->config->get('APP_ENV') === 'development') {
            return Response::html(
                "<h1>Error</h1><pre>{$e->getMessage()}\n{$e->getTraceAsString()}</pre>",
                500
            );
        }

        return Response::html('<h1>500 Internal Server Error</h1>', 500);
    }
}
