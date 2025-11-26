#!/usr/bin/env php
<?php

/**
 * BlackNova Traders - Setup Script
 *
 * This script initializes the database and creates the initial game universe.
 */

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use BlackNova\Core\Config;
use BlackNova\Core\Database;

echo "BlackNova Traders - Setup\n";
echo "=========================\n\n";

// Load configuration
$config = new Config(__DIR__ . '/..');

// Check if .env exists
if (!file_exists(__DIR__ . '/../.env')) {
    echo "Error: .env file not found!\n";
    echo "Please copy .env.example to .env and configure your database settings.\n";
    exit(1);
}

try {
    // Connect to database
    echo "Connecting to database...\n";
    $db = new Database($config);
    echo "Connected successfully!\n\n";

    // Run schema
    echo "Creating database schema...\n";
    $schema = file_get_contents(__DIR__ . '/../database/schema.sql');
    $db->getPDO()->exec($schema);
    echo "Schema created successfully!\n\n";

    // Run seeds
    echo "Seeding initial data...\n";
    $seed = file_get_contents(__DIR__ . '/../database/seed.sql');
    $db->getPDO()->exec($seed);
    echo "Data seeded successfully!\n\n";

    echo "Setup complete! You can now start the game.\n";
    echo "Run: php -S localhost:8000 -t public\n";

} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}
