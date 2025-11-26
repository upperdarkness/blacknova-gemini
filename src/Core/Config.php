<?php

declare(strict_types=1);

namespace BlackNova\Core;

class Config
{
    private array $values = [];

    public function __construct(string $basePath)
    {
        $envFile = $basePath . '/.env';

        if (file_exists($envFile)) {
            $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            foreach ($lines as $line) {
                if (strpos(trim($line), '#') === 0) {
                    continue;
                }

                list($key, $value) = explode('=', $line, 2);
                $this->values[trim($key)] = trim($value);
            }
        }
    }

    public function get(string $key, $default = null)
    {
        return $this->values[$key] ?? $default;
    }

    public function set(string $key, $value): void
    {
        $this->values[$key] = $value;
    }
}
