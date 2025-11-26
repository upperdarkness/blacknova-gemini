<?php

declare(strict_types=1);

namespace BlackNova\Models;

use BlackNova\Core\Database;

class Ship
{
    public function __construct(
        private Database $db
    ) {}

    public function findByUserId(int $userId): ?array
    {
        return $this->db->queryOne(
            'SELECT * FROM ships WHERE user_id = ?',
            [$userId]
        );
    }

    public function findById(int $shipId): ?array
    {
        return $this->db->queryOne(
            'SELECT * FROM ships WHERE id = ?',
            [$shipId]
        );
    }

    public function findInSector(int $sectorId): array
    {
        return $this->db->query(
            'SELECT s.*, u.username FROM ships s
             JOIN users u ON s.user_id = u.id
             WHERE s.sector_id = ?
             ORDER BY s.id',
            [$sectorId]
        );
    }

    public function updateLocation(int $shipId, int $sectorId, int $turnCost = 1): bool
    {
        $result = $this->db->execute(
            'UPDATE ships SET sector_id = ?, turns = turns - ?, updated_at = CURRENT_TIMESTAMP
             WHERE id = ? AND turns >= ?',
            [$sectorId, $turnCost, $shipId, $turnCost]
        );

        return $result > 0;
    }

    public function updateCargo(int $shipId, int $ore, int $organics, int $equipment): bool
    {
        $result = $this->db->execute(
            'UPDATE ships SET cargo_ore = ?, cargo_organics = ?, cargo_equipment = ?, updated_at = CURRENT_TIMESTAMP
             WHERE id = ?',
            [$ore, $organics, $equipment, $shipId]
        );

        return $result > 0;
    }

    public function updateCredits(int $shipId, int $credits): bool
    {
        $result = $this->db->execute(
            'UPDATE ships SET credits = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?',
            [$credits, $shipId]
        );

        return $result > 0;
    }

    public function updateHull(int $shipId, int $hull): bool
    {
        $result = $this->db->execute(
            'UPDATE ships SET hull = GREATEST(0, ?), updated_at = CURRENT_TIMESTAMP WHERE id = ?',
            [$hull, $shipId]
        );

        return $result > 0;
    }

    public function updateEnergy(int $shipId, int $energy): bool
    {
        $result = $this->db->execute(
            'UPDATE ships SET energy = GREATEST(0, ?), updated_at = CURRENT_TIMESTAMP WHERE id = ?',
            [$energy, $shipId]
        );

        return $result > 0;
    }

    public function getTotalCargo(array $ship): int
    {
        return $ship['cargo_ore'] + $ship['cargo_organics'] + $ship['cargo_equipment'];
    }

    public function getMaxCargo(array $ship): int
    {
        return $ship['cargo_holds'] * 100;
    }

    public function canCarry(array $ship, int $amount): bool
    {
        return ($this->getTotalCargo($ship) + $amount) <= $this->getMaxCargo($ship);
    }

    public function calculateWorth(array $ship): int
    {
        $worth = $ship['credits'];
        $worth += $ship['cargo_ore'] * 10;
        $worth += $ship['cargo_organics'] * 15;
        $worth += $ship['cargo_equipment'] * 20;
        $worth += $ship['engines'] * 1000;
        $worth += $ship['weapons'] * 1000;
        $worth += $ship['shields'] * 1000;

        return $worth;
    }
}
