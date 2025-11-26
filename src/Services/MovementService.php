<?php

declare(strict_types=1);

namespace BlackNova\Services;

use BlackNova\Core\Database;
use BlackNova\Models\Ship;
use BlackNova\Models\Sector;

class MovementService
{
    public function __construct(
        private Database $db,
        private Ship $shipModel,
        private Sector $sectorModel
    ) {}

    public function moveShip(int $shipId, int $targetSectorId): array
    {
        $ship = $this->shipModel->findById($shipId);

        if (!$ship) {
            return ['success' => false, 'message' => 'Ship not found'];
        }

        if ($ship['turns'] < 1) {
            return ['success' => false, 'message' => 'Not enough turns'];
        }

        if (!$this->sectorModel->canMoveToSector($ship['sector_id'], $targetSectorId)) {
            return ['success' => false, 'message' => 'No route to that sector'];
        }

        if ($this->shipModel->updateLocation($shipId, $targetSectorId, 1)) {
            return [
                'success' => true,
                'message' => 'Moved to sector ' . $targetSectorId,
                'sector_id' => $targetSectorId
            ];
        }

        return ['success' => false, 'message' => 'Movement failed'];
    }

    public function getSectorInfo(int $sectorId): array
    {
        $sector = $this->sectorModel->findById($sectorId);

        if (!$sector) {
            return [];
        }

        $info = [
            'sector' => $sector,
            'links' => $this->sectorModel->getLinkedSectors($sectorId),
            'ships' => $this->shipModel->findInSector($sectorId),
            'port' => null,
            'planet' => null
        ];

        if ($sector['has_port']) {
            $info['port'] = $this->sectorModel->getPort($sectorId);
        }

        if ($sector['has_planet']) {
            $info['planet'] = $this->sectorModel->getPlanet($sectorId);
        }

        return $info;
    }

    public function scan(int $shipId): array
    {
        $ship = $this->shipModel->findById($shipId);

        if (!$ship) {
            return [];
        }

        return $this->getSectorInfo($ship['sector_id']);
    }
}
