<?php
namespace App\Services;

class EconomyService
{
    public static function calculatePrice(array $commodityData): int
    {
        $stock = $commodityData['stock'];
        $cap = $commodityData['capacity'];
        $base = $commodityData['base_price'];
        if ($cap <= 0) return $base;
        
        $scarcity = 1 + (($cap - $stock) / $cap);
        return (int) round($base * $scarcity);
    }
}