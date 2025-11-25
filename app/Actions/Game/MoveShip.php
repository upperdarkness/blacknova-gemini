<?php
namespace App\Actions\Game;

use App\Models\Ship;
use Illuminate\Support\Facades\DB;
use App\Events\SectorUpdated;
use Exception;

class MoveShip
{
    const TURN_COST = 1;
    const BASE_ENERGY_COST = 10;

    public function execute(Ship $ship, int $targetSectorId): void
    {
        DB::transaction(function () use ($ship, $targetSectorId) {
            $ship->refresh();

            if ($ship->turns < self::TURN_COST) throw new Exception("Not enough turns.");
            if ($ship->energy < self::BASE_ENERGY_COST) throw new Exception("Not enough energy.");

            // Check Adjacency
            $hasLink = DB::table('sector_links')
                ->where('source_sector_id', $ship->sector_id)
                ->where('target_sector_id', $targetSectorId)
                ->exists();

            if (!$hasLink) throw new Exception("No warp link to that sector.");

            // 1. Notify Departure
            SectorUpdated::dispatch($ship->sector_id, 'ship_departure', "Sensors detect a warp signature leaving.");

            // 2. Move
            $ship->turns -= self::TURN_COST;
            $ship->energy -= self::BASE_ENERGY_COST;
            $ship->sector_id = $targetSectorId;
            $ship->save();
            
            // 3. Notify Arrival
            SectorUpdated::dispatch($targetSectorId, 'ship_arrival', "WARNING: High energy signature detected! Ship incoming.");
        });
    }
}