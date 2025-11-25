<?php
namespace App\Actions\Combat;

use App\Models\Ship;
use Illuminate\Support\Facades\DB;
use Exception;

class AttackShip
{
    const ATTACK_COST = 5; 

    public function execute(Ship $attacker, Ship $defender): array
    {
        if ($attacker->turns < self::ATTACK_COST) throw new Exception("Not enough turns.");
        if ($attacker->sector_id !== $defender->sector_id) throw new Exception("Target out of range.");

        return DB::transaction(function () use ($attacker, $defender) {
            $attacker->turns -= self::ATTACK_COST;
            $attacker->save();

            $attLasers = $attacker->components['lasers'] ?? 1;
            $defShields = $defender->components['shields'] ?? 0;
            $defEngines = $defender->components['engines'] ?? 1;

            $baseDmg = config("game_components.lasers.$attLasers.damage", 10);
            $mitigation = config("game_components.shields.$defShields.mitigation", 0);
            $actualDmg = max(0, ($baseDmg * rand(90, 110) / 100) - $mitigation);

            // Evasion Logic
            $hitChance = 85 + ($attLasers * 5) - ($defEngines * 5);
            if (rand(0, 100) > $hitChance) {
                return ['status' => 'miss', 'damage' => 0];
            }

            $defender->hull -= $actualDmg;

            if ($defender->hull <= 0) {
                $loot = (int) ($defender->credits * 0.10);
                $attacker->credits += $loot;
                $attacker->save();

                // Reset Loser (Escape Pod)
                $defender->hull = 100;
                $defender->energy = 1000;
                $defender->cargo = [];
                $defender->sector_id = 1; // Earth
                $defender->save();

                return ['status' => 'destroyed', 'damage' => $actualDmg];
            } else {
                $defender->save();
                return ['status' => 'hit', 'damage' => $actualDmg];
            }
        });
    }
}