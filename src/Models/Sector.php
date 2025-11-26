<?php

declare(strict_types=1);

namespace BlackNova\Models;

use BlackNova\Core\Database;

class Sector
{
    public function __construct(
        private Database $db
    ) {}

    public function findById(int $sectorId): ?array
    {
        return $this->db->queryOne(
            'SELECT * FROM sectors WHERE id = ?',
            [$sectorId]
        );
    }

    public function getLinkedSectors(int $sectorId): array
    {
        // Get all sectors linked from this sector
        return $this->db->query(
            'SELECT s.*, sl.is_one_way
             FROM sectors s
             JOIN sector_links sl ON s.id = sl.target_sector_id
             WHERE sl.source_sector_id = ?
             ORDER BY s.id',
            [$sectorId]
        );
    }

    public function canMoveToSector(int $fromSectorId, int $toSectorId): bool
    {
        $link = $this->db->queryOne(
            'SELECT id FROM sector_links
             WHERE source_sector_id = ? AND target_sector_id = ?',
            [$fromSectorId, $toSectorId]
        );

        return $link !== null;
    }

    public function getPort(int $sectorId): ?array
    {
        return $this->db->queryOne(
            'SELECT * FROM ports WHERE sector_id = ?',
            [$sectorId]
        );
    }

    public function getPlanet(int $sectorId): ?array
    {
        return $this->db->queryOne(
            'SELECT * FROM planets WHERE sector_id = ?',
            [$sectorId]
        );
    }

    public function setBeacon(int $sectorId, ?string $beacon): bool
    {
        $result = $this->db->execute(
            'UPDATE sectors SET beacon = ? WHERE id = ?',
            [$beacon, $sectorId]
        );

        return $result > 0;
    }
}
