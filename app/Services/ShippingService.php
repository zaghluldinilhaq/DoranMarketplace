<?php

namespace App\Services;

class ShippingService
{
    public function availableOptions(int $totalWeightGram): array
    {
        $couriers = config('store.couriers', []);
        $kg = max(1, (int) ceil($totalWeightGram / 1000));
        $options = [];

        foreach ($couriers as $code => $cfg) {
            if ($code === 'digital' && $totalWeightGram > 0) {
                continue;
            }

            $cost = $cfg['base_cost'] === 0
                ? 0
                : $cfg['base_cost'] + (($kg - 1) * $cfg['per_kg_cost']);

            $options[$code] = [
                'code' => $code,
                'courier' => $cfg['courier'],
                'service' => $cfg['service'],
                'eta' => $cfg['eta'],
                'cost' => (int) $cost,
            ];
        }

        return $options;
    }
}
