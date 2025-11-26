<?php

declare(strict_types=1);

namespace BlackNova\Services;

use BlackNova\Core\Database;
use BlackNova\Models\Ship;

class GameService
{
    public function __construct(
        private Database $db,
        private Ship $shipModel
    ) {}

    public function regenerateTurns(): void
    {
        // Regenerate turns for all ships
        $this->db->execute(
            'UPDATE ships SET turns = LEAST(turns + 100, 10000)'
        );
    }

    public function regenerateEnergy(): void
    {
        // Regenerate energy for all ships
        $this->db->execute(
            'UPDATE ships SET energy = LEAST(energy + 100, 10000)'
        );
    }

    public function getTopPlayers(int $limit = 10): array
    {
        return $this->db->query(
            'SELECT s.*, u.username,
             (s.credits + (s.cargo_ore * 10) + (s.cargo_organics * 15) + (s.cargo_equipment * 20)) as total_worth
             FROM ships s
             JOIN users u ON s.user_id = u.id
             ORDER BY total_worth DESC
             LIMIT ?',
            [$limit]
        );
    }

    public function getGameStats(): array
    {
        $stats = [];

        $stats['total_players'] = $this->db->queryOne(
            'SELECT COUNT(*) as count FROM users WHERE is_active = TRUE'
        )['count'] ?? 0;

        $stats['total_ships'] = $this->db->queryOne(
            'SELECT COUNT(*) as count FROM ships'
        )['count'] ?? 0;

        $stats['total_sectors'] = $this->db->queryOne(
            'SELECT COUNT(*) as count FROM sectors'
        )['count'] ?? 0;

        $stats['total_ports'] = $this->db->queryOne(
            'SELECT COUNT(*) as count FROM ports'
        )['count'] ?? 0;

        $stats['total_combat'] = $this->db->queryOne(
            'SELECT COUNT(*) as count FROM combat_logs'
        )['count'] ?? 0;

        return $stats;
    }

    public function upgradeShip(int $shipId, string $component): array
    {
        $ship = $this->shipModel->findById($shipId);

        if (!$ship) {
            return ['success' => false, 'message' => 'Ship not found'];
        }

        $costs = [
            'engines' => [1000, 5000, 20000, 50000],
            'weapons' => [1000, 5000, 20000, 50000],
            'shields' => [1000, 5000, 20000, 50000],
            'cargo_holds' => [500, 1000, 2000, 4000, 8000]
        ];

        if (!isset($costs[$component])) {
            return ['success' => false, 'message' => 'Invalid component'];
        }

        $currentLevel = $ship[$component];
        $maxLevel = count($costs[$component]);

        if ($currentLevel >= $maxLevel) {
            return ['success' => false, 'message' => 'Component already at max level'];
        }

        $cost = $costs[$component][$currentLevel];

        if ($ship['credits'] < $cost) {
            return ['success' => false, 'message' => 'Not enough credits'];
        }

        $this->db->beginTransaction();

        try {
            $this->db->execute(
                "UPDATE ships SET $component = $component + 1, credits = credits - ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?",
                [$cost, $shipId]
            );

            if ($component === 'cargo_holds') {
                // No max_hull update needed
            } else if ($component === 'engines') {
                // Engines don't affect max hull
            } else {
                // Weapons and shields increase max hull
                $this->db->execute(
                    'UPDATE ships SET max_hull = max_hull + 20, hull = LEAST(hull + 20, max_hull + 20) WHERE id = ?',
                    [$shipId]
                );
            }

            $this->db->commit();

            return [
                'success' => true,
                'message' => ucfirst($component) . ' upgraded to level ' . ($currentLevel + 1),
                'cost' => $cost
            ];
        } catch (\Exception $e) {
            $this->db->rollback();
            return ['success' => false, 'message' => 'Upgrade failed'];
        }
    }
}
