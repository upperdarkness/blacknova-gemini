<?php

declare(strict_types=1);

namespace BlackNova\Services;

use BlackNova\Core\Database;
use BlackNova\Models\Ship;
use BlackNova\Models\Port;

class TradingService
{
    public function __construct(
        private Database $db,
        private Ship $shipModel,
        private Port $portModel
    ) {}

    public function buyFromPort(
        int $shipId,
        int $portId,
        string $commodity,
        int $amount
    ): array {
        if (!in_array($commodity, ['ore', 'organics', 'equipment'])) {
            return ['success' => false, 'message' => 'Invalid commodity'];
        }

        $ship = $this->shipModel->findById($shipId);
        $port = $this->portModel->findById($portId);

        if (!$ship || !$port) {
            return ['success' => false, 'message' => 'Invalid ship or port'];
        }

        // Check if ship is at port
        if ($ship['sector_id'] !== $port['sector_id']) {
            return ['success' => false, 'message' => 'You are not at this port'];
        }

        // Check stock
        $stockField = $commodity . '_stock';
        if ($port[$stockField] < $amount) {
            return ['success' => false, 'message' => 'Insufficient stock'];
        }

        // Check cargo space
        if (!$this->shipModel->canCarry($ship, $amount)) {
            return ['success' => false, 'message' => 'Not enough cargo space'];
        }

        // Calculate cost
        $priceField = $commodity . '_price';
        $totalCost = $port[$priceField] * $amount;

        if ($ship['credits'] < $totalCost) {
            return ['success' => false, 'message' => 'Not enough credits'];
        }

        // Perform transaction
        $this->db->beginTransaction();

        try {
            // Update port
            $this->portModel->trade($portId, $commodity, $amount, true);

            // Update ship
            $cargoField = 'cargo_' . $commodity;
            $newCargo = $ship[$cargoField] + $amount;
            $newCredits = $ship['credits'] - $totalCost;

            $this->db->execute(
                "UPDATE ships SET $cargoField = ?, credits = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?",
                [$newCargo, $newCredits, $shipId]
            );

            $this->db->commit();

            // Update port prices
            $this->portModel->updatePrices($portId);

            return [
                'success' => true,
                'message' => "Bought $amount units of $commodity for $totalCost credits",
                'credits_spent' => $totalCost
            ];
        } catch (\Exception $e) {
            $this->db->rollback();
            return ['success' => false, 'message' => 'Transaction failed'];
        }
    }

    public function sellToPort(
        int $shipId,
        int $portId,
        string $commodity,
        int $amount
    ): array {
        if (!in_array($commodity, ['ore', 'organics', 'equipment'])) {
            return ['success' => false, 'message' => 'Invalid commodity'];
        }

        $ship = $this->shipModel->findById($shipId);
        $port = $this->portModel->findById($portId);

        if (!$ship || !$port) {
            return ['success' => false, 'message' => 'Invalid ship or port'];
        }

        // Check if ship is at port
        if ($ship['sector_id'] !== $port['sector_id']) {
            return ['success' => false, 'message' => 'You are not at this port'];
        }

        // Check ship cargo
        $cargoField = 'cargo_' . $commodity;
        if ($ship[$cargoField] < $amount) {
            return ['success' => false, 'message' => 'Not enough cargo'];
        }

        // Calculate earnings (sell for 90% of buy price)
        $priceField = $commodity . '_price';
        $totalEarnings = (int)($port[$priceField] * $amount * 0.9);

        // Perform transaction
        $this->db->beginTransaction();

        try {
            // Update port
            $this->portModel->trade($portId, $commodity, $amount, false);

            // Update ship
            $newCargo = $ship[$cargoField] - $amount;
            $newCredits = $ship['credits'] + $totalEarnings;

            $this->db->execute(
                "UPDATE ships SET $cargoField = ?, credits = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?",
                [$newCargo, $newCredits, $shipId]
            );

            $this->db->commit();

            // Update port prices
            $this->portModel->updatePrices($portId);

            return [
                'success' => true,
                'message' => "Sold $amount units of $commodity for $totalEarnings credits",
                'credits_earned' => $totalEarnings
            ];
        } catch (\Exception $e) {
            $this->db->rollback();
            return ['success' => false, 'message' => 'Transaction failed'];
        }
    }
}
