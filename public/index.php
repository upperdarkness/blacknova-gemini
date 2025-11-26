<?php
/**
 * BlackNova Traders - Entry Point
 */

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use BlackNova\Core\Application;
use BlackNova\Core\Request;

session_start();

$app = new Application(__DIR__ . '/..');
$request = Request::capture();
$response = $app->handle($request);
$response->send();
