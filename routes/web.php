<?php

use BlackNova\Controllers\HomeController;
use BlackNova\Controllers\AuthController;
use BlackNova\Controllers\GameController;

/** @var \BlackNova\Core\Router $router */
$router = $this->router;

// Home
$router->get('/', [HomeController::class, 'index']);

// Authentication
$router->get('/login', [AuthController::class, 'showLogin']);
$router->post('/login', [AuthController::class, 'login']);
$router->get('/register', [AuthController::class, 'showRegister']);
$router->post('/register', [AuthController::class, 'register']);
$router->get('/logout', [AuthController::class, 'logout']);

// Game
$router->get('/game', [GameController::class, 'index']);
$router->post('/game/move', [GameController::class, 'move']);
$router->post('/game/trade', [GameController::class, 'trade']);
$router->post('/game/attack', [GameController::class, 'attack']);
$router->post('/game/upgrade', [GameController::class, 'upgrade']);
$router->get('/game/rankings', [GameController::class, 'rankings']);
$router->get('/game/stats', [GameController::class, 'stats']);