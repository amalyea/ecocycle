<?php

namespace App\Services;

use App\Models\ImpactLog;
use App\Models\Item;

class ImpactCalculator
{
    public function calculate(Item $item, string $pathway): array
    {
        $factors = config('impact.factors');
        $base = $factors[$item->material] ?? $factors['default'];
        $multiplier = config("impact.pathway_multiplier.$pathway", 0);
        $weight = (float) $item->weight_kg;

        return [
            'water_saved' => round($base['water'] * $weight * $multiplier, 2),
            'co2_reduced' => round($base['co2'] * $weight * $multiplier, 2),
        ];
    }

    public function record(Item $item, string $pathway): ImpactLog
    {
        $impact = $this->calculate($item, $pathway);

        return ImpactLog::updateOrCreate(
            ['item_id' => $item->id], // prevents double counting
            [
                'user_id'     => $item->user_id,
                'pathway'     => $pathway, // required column (donation | upcycle)
                'water_saved' => $impact['water_saved'],
                'co2_reduced' => $impact['co2_reduced'],
            ]
        );
    }
}
