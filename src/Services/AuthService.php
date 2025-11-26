<?php

declare(strict_types=1);

namespace BlackNova\Services;

use BlackNova\Core\Database;
use BlackNova\Core\Request;

class AuthService
{
    public function __construct(
        private Database $db
    ) {}

    public function register(string $username, string $password, string $email): ?int
    {
        // Validate input
        if (strlen($username) < 3 || strlen($password) < 6) {
            return null;
        }

        // Check if user exists
        $existing = $this->db->queryOne(
            'SELECT id FROM users WHERE username = ? OR email = ?',
            [$username, $email]
        );

        if ($existing) {
            return null;
        }

        // Create user
        $passwordHash = password_hash($password, PASSWORD_BCRYPT);

        try {
            $userId = $this->db->insert(
                'INSERT INTO users (username, password_hash, email) VALUES (?, ?, ?) RETURNING id',
                [$username, $passwordHash, $email]
            );

            // Create initial ship
            $this->createInitialShip($userId);

            return $userId;
        } catch (\Exception $e) {
            return null;
        }
    }

    public function login(string $username, string $password): ?array
    {
        $user = $this->db->queryOne(
            'SELECT id, username, password_hash, email FROM users WHERE username = ? AND is_active = TRUE',
            [$username]
        );

        if (!$user || !password_verify($password, $user['password_hash'])) {
            return null;
        }

        // Update last login
        $this->db->execute(
            'UPDATE users SET last_login = CURRENT_TIMESTAMP WHERE id = ?',
            [$user['id']]
        );

        return [
            'id' => $user['id'],
            'username' => $user['username'],
            'email' => $user['email']
        ];
    }

    public function getUser(int $userId): ?array
    {
        return $this->db->queryOne(
            'SELECT id, username, email, created_at, last_login FROM users WHERE id = ?',
            [$userId]
        );
    }

    private function createInitialShip(int $userId): void
    {
        // Find a random safe sector (federated or neutral)
        $sector = $this->db->queryOne(
            "SELECT id FROM sectors WHERE zone_type IN ('federated', 'neutral') ORDER BY RANDOM() LIMIT 1"
        );

        if (!$sector) {
            // Fallback to sector 1
            $sectorId = 1;
        } else {
            $sectorId = $sector['id'];
        }

        $this->db->execute(
            'INSERT INTO ships (user_id, name, sector_id, credits, turns, energy, hull, max_hull, engines, weapons, shields, cargo_holds)
             VALUES (?, ?, ?, 1000, 1000, 1000, 100, 100, 1, 1, 0, 5)',
            [$userId, 'Ship', $sectorId]
        );
    }

    public function getCurrentUser(Request $request): ?array
    {
        $userId = $request->session('user_id');

        if (!$userId) {
            return null;
        }

        return $this->getUser((int)$userId);
    }

    public function requireAuth(Request $request): ?array
    {
        $user = $this->getCurrentUser($request);

        if (!$user) {
            header('Location: /login');
            exit;
        }

        return $user;
    }
}
