<?php

declare(strict_types=1);

namespace BlackNova\Models;

use BlackNova\Core\Database;

class Port
{
    public function __construct(
        private Database $db
    ) {}

    public function findById(int $portId): ?array
    {
        return $this->db->queryOne(
            'SELECT * FROM ports WHERE id = ?',
            [$portId]
        );
    }

    public function findBySector(int $sectorId): ?array
    {
        return $this->db->queryOne(
            'SELECT * FROM ports WHERE sector_id = ?',
            [$sectorId]
        );
    }

    public function trade(
        int $portId,
        string $commodity,
        int $amount,
        bool $buying
    ): bool {
        $stockField = $commodity . '_stock';
        $capacityField = $commodity . '_capacity';

        if ($buying) {
            // Player buying from port (port stock decreases)
            $sql = "UPDATE ports SET $stockField = GREATEST(0, $stockField - ?),
                    last_trade = CURRENT_TIMESTAMP WHERE id = ? AND $stockField >= ?";
            $params = [$amount, $portId, $amount];
        } else {
            // Player selling to port (port stock increases)
            $sql = "UPDATE ports SET $stockField = LEAST($capacityField, $stockField + ?),
                    last_trade = CURRENT_TIMESTAMP WHERE id = ?";
            $params = [$amount, $portId];
        }

        $result = $this->db->execute($sql, $params);
        return $result > 0;
    }

    public function updatePrices(int $portId): void
    {
        $port = $this->findById($portId);
        if (!$port) {
            return;
        }

        // Adjust prices based on stock levels
        foreach (['ore', 'organics', 'equipment'] as $commodity) {
            $stock = $port[$commodity . '_stock'];
            $capacity = $port[$commodity . '_capacity'];
            $basePrice = $this->getBasePrice($commodity);

            // Price increases when stock is low, decreases when high
            $ratio = $stock / $capacity;
            $multiplier = 1 + (0.5 - $ratio); // Range: 0.5x to 1.5x

            $newPrice = (int)($basePrice * $multiplier);

            $this->db->execute(
                "UPDATE ports SET {$commodity}_price = ? WHERE id = ?",
                [$newPrice, $portId]
            );
        }
    }

    private function getBasePrice(string $commodity): int
    {
        return match ($commodity) {
            'ore' => 10,
            'organics' => 15,
            'equipment' => 20,
            default => 10
        };
    }

    public function regenerateStock(int $portId): void
    {
        // Regenerate stock towards capacity
        $this->db->execute(
            'UPDATE ports SET
             ore_stock = LEAST(ore_capacity, ore_stock + 100),
             organics_stock = LEAST(organics_capacity, organics_stock + 100),
             equipment_stock = LEAST(equipment_capacity, equipment_stock + 100)
             WHERE id = ?',
            [$portId]
        );
    }
}
