<?php
return [
    'engines' => [
        1 => ['name' => 'Ion Drive', 'cost' => 1000],
        2 => ['name' => 'Warp Drive', 'cost' => 5000],
        3 => ['name' => 'Jump Gate', 'cost' => 20000],
    ],
    'lasers' => [
        1 => ['name' => 'Pulse Laser', 'cost' => 1000, 'damage' => 10],
        2 => ['name' => 'Beam Laser', 'cost' => 5000, 'damage' => 25],
        3 => ['name' => 'Plasma Cannon', 'cost' => 20000, 'damage' => 60],
    ],
    'shields' => [
        1 => ['name' => 'Deflector', 'cost' => 1000, 'mitigation' => 5],
        2 => ['name' => 'Force Field', 'cost' => 5000, 'mitigation' => 15],
    ]
];