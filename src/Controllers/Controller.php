<?php

declare(strict_types=1);

namespace BlackNova\Controllers;

use BlackNova\Core\Application;
use BlackNova\Core\Database;
use BlackNova\Core\Response;

abstract class Controller
{
    protected Application $app;
    protected Database $db;

    public function __construct(Application $app)
    {
        $this->app = $app;
        $this->db = $app->getDatabase();
    }

    protected function view(string $view, array $data = []): Response
    {
        $viewPath = __DIR__ . '/../../views/' . $view . '.php';

        if (!file_exists($viewPath)) {
            return Response::html('<h1>View not found: ' . $view . '</h1>', 404);
        }

        ob_start();
        extract($data);
        require $viewPath;
        $content = ob_get_clean();

        return Response::html($content);
    }

    protected function json(array $data, int $statusCode = 200): Response
    {
        return Response::json($data, $statusCode);
    }

    protected function redirect(string $url): Response
    {
        return Response::redirect($url);
    }
}
