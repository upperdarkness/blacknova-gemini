#!/usr/bin/env php
<?php

/**
 * BlackNova Traders - Game Tick
 *
 * This script runs periodic game maintenance tasks.
 * Run this with cron every 5-10 minutes.
 */

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use BlackNova\Core\Config;
use BlackNova\Core\Database;
use BlackNova\Services\GameService;
use BlackNova\Models\Ship;
use BlackNova\Models\Port;

$config = new Config(__DIR__ . '/..');
$db = new Database($config);

echo "[" . date('Y-m-d H:i:s') . "] Running game tick...\n";

try {
    $shipModel = new Ship($db);
    $portModel = new Port($db);
    $gameService = new GameService($db, $shipModel);

    // Regenerate turns and energy
    echo "Regenerating turns and energy...\n";
    $gameService->regenerateTurns();
    $gameService->regenerateEnergy();

    // Regenerate port stocks
    echo "Regenerating port stocks...\n";
    $ports = $db->query('SELECT id FROM ports');
    foreach ($ports as $port) {
        $portModel->regenerateStock($port['id']);
    }

    echo "Game tick completed successfully!\n";

} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}
