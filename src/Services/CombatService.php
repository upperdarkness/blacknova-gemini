<?php

declare(strict_types=1);

namespace BlackNova\Services;

use BlackNova\Core\Database;
use BlackNova\Models\Ship;

class CombatService
{
    public function __construct(
        private Database $db,
        private Ship $shipModel
    ) {}

    public function attackShip(int $attackerId, int $defenderId): array
    {
        $attacker = $this->shipModel->findById($attackerId);
        $defender = $this->shipModel->findById($defenderId);

        if (!$attacker || !$defender) {
            return ['success' => false, 'message' => 'Invalid ships'];
        }

        // Must be in same sector
        if ($attacker['sector_id'] !== $defender['sector_id']) {
            return ['success' => false, 'message' => 'Ships not in same sector'];
        }

        // Check turns and energy
        if ($attacker['turns'] < 1) {
            return ['success' => false, 'message' => 'Not enough turns'];
        }

        if ($attacker['energy'] < 10) {
            return ['success' => false, 'message' => 'Not enough energy'];
        }

        // Calculate damage
        $attackerDamage = $this->calculateDamage($attacker);
        $defenderDamage = $this->calculateDamage($defender);

        // Apply shields
        $attackerDamage = max(0, $attackerDamage - ($defender['shields'] * 5));
        $defenderDamage = max(0, $defenderDamage - ($attacker['shields'] * 5));

        // Apply damage
        $newDefenderHull = max(0, $defender['hull'] - $attackerDamage);
        $newAttackerHull = max(0, $attacker['hull'] - $defenderDamage);

        $this->db->beginTransaction();

        try {
            // Update ships
            $this->shipModel->updateHull($defenderId, $newDefenderHull);
            $this->shipModel->updateHull($attackerId, $newAttackerHull);

            // Update attacker energy and turns
            $this->db->execute(
                'UPDATE ships SET energy = energy - 10, turns = turns - 1 WHERE id = ?',
                [$attackerId]
            );

            $creditsStolen = 0;
            $winner = null;

            // Check for destruction
            if ($newDefenderHull <= 0) {
                $creditsStolen = (int)($defender['credits'] * 0.5);
                $this->shipModel->updateCredits($attackerId, $attacker['credits'] + $creditsStolen);

                // Respawn defender
                $this->respawnShip($defenderId);

                // Update kill count
                $this->db->execute('UPDATE ships SET kills = kills + 1 WHERE id = ?', [$attackerId]);
                $this->db->execute('UPDATE ships SET deaths = deaths + 1 WHERE id = ?', [$defenderId]);

                $winner = $attackerId;
            }

            // Log combat
            $this->db->execute(
                'INSERT INTO combat_logs (attacker_id, defender_id, sector_id, attacker_damage, defender_damage, winner_id, credits_stolen)
                 VALUES (?, ?, ?, ?, ?, ?, ?)',
                [$attackerId, $defenderId, $attacker['sector_id'], $attackerDamage, $defenderDamage, $winner, $creditsStolen]
            );

            $this->db->commit();

            return [
                'success' => true,
                'message' => 'Combat complete',
                'attacker_damage' => $attackerDamage,
                'defender_damage' => $defenderDamage,
                'defender_destroyed' => $newDefenderHull <= 0,
                'credits_stolen' => $creditsStolen
            ];
        } catch (\Exception $e) {
            $this->db->rollback();
            return ['success' => false, 'message' => 'Combat failed'];
        }
    }

    private function calculateDamage(array $ship): int
    {
        $baseDamage = $ship['weapons'] * 10;
        $variance = rand(-20, 20); // +/- 20% variance
        return max(0, $baseDamage + (int)($baseDamage * $variance / 100));
    }

    private function respawnShip(int $shipId): void
    {
        // Find a safe sector
        $sector = $this->db->queryOne(
            "SELECT id FROM sectors WHERE zone_type = 'federated' ORDER BY RANDOM() LIMIT 1"
        );

        $sectorId = $sector ? $sector['id'] : 1;

        // Reset ship with reduced resources
        $this->db->execute(
            'UPDATE ships SET
             sector_id = ?,
             hull = max_hull,
             energy = 500,
             turns = 500,
             credits = GREATEST(100, credits / 2),
             cargo_ore = 0,
             cargo_organics = 0,
             cargo_equipment = 0
             WHERE id = ?',
            [$sectorId, $shipId]
        );
    }
}
