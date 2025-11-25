<?php
namespace App\Actions\Economy;

use App\Models\Ship;
use App\Models\Port;
use App\Services\EconomyService;
use Illuminate\Support\Facades\DB;
use Exception;

class TradePort
{
    public function execute(Ship $ship, string $type, int $amount, string $action): void
    {
        if ($amount <= 0) throw new Exception("Invalid amount.");

        DB::transaction(function () use ($ship, $type, $amount, $action) {
            $ship->refresh();
            $port = Port::where('sector_id', $ship->sector_id)->lockForUpdate()->firstOrFail();
            $commodities = $port->commodities;
            
            if (!isset($commodities[$type])) throw new Exception("Port does not trade $type.");

            $comData = $commodities[$type];
            $unitPrice = EconomyService::calculatePrice($comData);
            $totalCost = $unitPrice * $amount;
            $shipCargo = $ship->cargo; 

            if ($action === 'buy') {
                if ($comData['stock'] < $amount) throw new Exception("Port understocked.");
                if ($ship->credits < $totalCost) throw new Exception("Insufficient credits.");
                
                $ship->credits -= $totalCost;
                $shipCargo[$type] = ($shipCargo[$type] ?? 0) + $amount;
                $comData['stock'] -= $amount;
            } else {
                if (($shipCargo[$type] ?? 0) < $amount) throw new Exception("You don't have that cargo.");
                
                $ship->credits += $totalCost;
                $shipCargo[$type] -= $amount;
                $comData['stock'] = min($comData['stock'] + $amount, $comData['capacity']);
            }

            $commodities[$type] = $comData;
            $port->commodities = $commodities;
            $port->save();
            $ship->cargo = $shipCargo;
            $ship->save();
        });
    }
}