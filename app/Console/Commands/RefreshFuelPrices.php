<?php

namespace App\Console\Commands;

use App\Services\FuelPriceAutoUpdater;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

class RefreshFuelPrices extends Command
{
    protected $signature = 'fuel:refresh';

    protected $description = 'Refresh CA HUBB fuel prices from current sources';

    public function handle(FuelPriceAutoUpdater $updater): int
    {
        Cache::forget('fuel_auto_refresh_' . now()->format('Y-m-d-H'));

        $fuel = $updater->refreshIfNeeded();

        if (! $fuel) {
            $this->error('Fuel refresh returned no data.');

            return self::FAILURE;
        }

        // Daily source check completed successfully.
        // Keep the same prices when unchanged, but record today's check time.
        $fuel->touch();
        $fuel->refresh();

        $this->info(
            'Petrol=' . $fuel->petrol_super .
            ' HSD=' . $fuel->high_speed_diesel .
            ' Octane=' . $fuel->high_octane .
            ' LPG=' . $fuel->lpg .
            ' Kerosene=' . $fuel->kerosene_oil
        );

        return self::SUCCESS;
    }
}
