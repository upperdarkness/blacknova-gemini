<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Sector;
use App\Models\Port;

class UniverseSeeder extends Seeder
{
    const UNIVERSE_RADIUS = 5; 

    public function run(): void
    {
        $this->command->info('Generating Galaxy...');
        
        $sectorsToInsert = [];
        $coordinateMap = [];
        $idCounter = 1;

        // 1. Generate Grid
        for ($x = -self::UNIVERSE_RADIUS; $x <= self::UNIVERSE_RADIUS; $x++) {
            for ($y = -self::UNIVERSE_RADIUS; $y <= self::UNIVERSE_RADIUS; $y++) {
                for ($z = -self::UNIVERSE_RADIUS; $z <= self::UNIVERSE_RADIUS; $z++) {
                    
                    // 30% chance of empty space
                    if (rand(0, 100) > 70) continue;

                    $dist = sqrt(pow($x, 2) + pow($y, 2) + pow($z, 2));
                    $zone = ($dist < 3) ? 'federation' : 'war';
                    $hasPort = rand(0, 100) < 40;

                    $sectorsToInsert[] = [
                        'id' => $idCounter,
                        'name' => ($zone == 'federation' ? 'Sol ' : 'Deep ') . $idCounter,
                        'x' => $x, 'y' => $y, 'z' => $z,
                        'zone_type' => $zone,
                        'has_port' => $hasPort,
                        'created_at' => now(), 'updated_at' => now()
                    ];
                    $coordinateMap["$x,$y,$z"] = $idCounter;
                    $idCounter++;
                }
            }
        }
        
        foreach(array_chunk($sectorsToInsert, 500) as $chunk) Sector::insert($chunk);
        DB::statement("SELECT setval('sectors_id_seq', $idCounter)");

        // 2. Generate Links
        $links = [];
        foreach ($sectorsToInsert as $s) {
            $x=$s['x']; $y=$s['y']; $z=$s['z'];
            $dirs = [[$x+1,$y,$z], [$x-1,$y,$z], [$x,$y+1,$z], [$x,$y-1,$z], [$x,$y,$z+1], [$x,$y,$z-1]];
            foreach($dirs as $d) {
                $k = "{$d[0]},{$d[1]},{$d[2]}";
                if(isset($coordinateMap[$k])) {
                    $links[] = ['source_sector_id'=>$s['id'], 'target_sector_id'=>$coordinateMap[$k]];
                }
            }
        }
        foreach(array_chunk($links, 1000) as $chunk) DB::table('sector_links')->insertOrIgnore($chunk);

        // 3. Generate Ports
        $ports = [];
        foreach ($sectorsToInsert as $s) {
            if (!$s['has_port']) continue;
            $ports[] = [
                'sector_id' => $s['id'],
                'name' => $s['name'] . ' Station',
                'commodities' => json_encode([
                    'ore' => ['stock'=>rand(500,1000), 'capacity'=>1000, 'base_price'=>10],
                    'goods' => ['stock'=>rand(100,200), 'capacity'=>500, 'base_price'=>50]
                ]),
                'created_at' => now(), 'updated_at' => now()
            ];
        }
        foreach(array_chunk($ports, 500) as $chunk) Port::insert($chunk);
    }
}