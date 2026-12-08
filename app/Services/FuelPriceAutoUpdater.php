<?php

namespace App\Services;

use App\Models\FuelPrice;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FuelPriceAutoUpdater
{
    public function refreshIfNeeded(): ?FuelPrice
    {
        $cacheKey = 'fuel_auto_refresh_' . now('Asia/Karachi')->format('Y-m-d-H');

        if (Cache::has($cacheKey)) {
            return FuelPrice::latest('id')->first();
        }

        Cache::put($cacheKey, true, now()->addHour());

        $previous = FuelPrice::latest('id')->first();

        try {
            $main = $this->fetchMainRates();
            $secondary = $this->fetchSecondaryRates();

            $petrol = $main['petrol']
                ?? $previous?->petrol_super;

            $hsd = $main['hsd']
                ?? $previous?->high_speed_diesel;

            $octane = $secondary['high_octane']
                ?? $previous?->high_octane;

            $lpg = $secondary['lpg']
                ?? $previous?->lpg;

            $kerosene = $secondary['kerosene_oil']
                ?? $previous?->kerosene_oil;

            if (! $petrol || ! $hsd) {
                return $previous;
            }

            $same =
                $previous &&
                round((float) $previous->petrol_super, 2)
                    === round((float) $petrol, 2) &&
                round((float) $previous->high_speed_diesel, 2)
                    === round((float) $hsd, 2) &&
                round((float) $previous->high_octane, 2)
                    === round((float) $octane, 2) &&
                round((float) $previous->lpg, 2)
                    === round((float) $lpg, 2) &&
                round((float) $previous->kerosene_oil, 2)
                    === round((float) $kerosene, 2);

            if ($same) {
                $previous->touch();
                return $previous->refresh();
            }

            return FuelPrice::create([
                'petrol_super' => $petrol,
                'high_speed_diesel' => $hsd,
                'high_octane' => $octane ?? 0,
                'lpg' => $lpg ?? 0,
                'kerosene_oil' => $kerosene ?? 0,
            ]);

        } catch (\Throwable $e) {
            Log::error('Fuel auto update failed', [
                'message' => $e->getMessage(),
            ]);

            return $previous;
        }
    }

    private function fetchMainRates(): array
    {
        /*
         * Primary:
         * Radio Pakistan republishes current Ministry of Energy /
         * Petroleum Division daily price revisions.
         */
        $urls = [
            'https://www.radio.gov.pk/search?query=petroleum%20prices',
            'https://www.radio.gov.pk/search?query=petrol%20diesel',
        ];

        $articleUrls = [];

        foreach ($urls as $url) {
            try {
                $response = Http::timeout(15)
                    ->retry(2, 500)
                    ->withHeaders([
                        'User-Agent' => 'Mozilla/5.0 CAHUBB Fuel Updater',
                    ])
                    ->get($url);

                if (! $response->successful()) {
                    continue;
                }

                preg_match_all(
                    '~href=["\']([^"\']+)["\']~i',
                    $response->body(),
                    $matches
                );

                foreach ($matches[1] ?? [] as $href) {
                    if (
                        stripos($href, 'petrol') === false &&
                        stripos($href, 'petroleum') === false
                    ) {
                        continue;
                    }

                    if (! str_starts_with($href, 'http')) {
                        $href = 'https://www.radio.gov.pk/' . ltrim($href, '/');
                    }

                    $articleUrls[] = $href;
                }

            } catch (\Throwable $e) {
                Log::warning('Radio Pakistan search failed', [
                    'message' => $e->getMessage(),
                ]);
            }
        }

        $articleUrls = array_values(array_unique($articleUrls));

        foreach (array_slice($articleUrls, 0, 15) as $url) {
            $rates = $this->parseRadioArticle($url);

            if ($rates) {
                return $rates;
            }
        }


        return [];
    }

    private function parseRadioArticle(string $url): ?array
    {
        try {
            $response = Http::timeout(15)
                ->retry(2, 500)
                ->withHeaders([
                    'User-Agent' => 'Mozilla/5.0 CAHUBB Fuel Updater',
                ])
                ->get($url);

            if (! $response->successful()) {
                return null;
            }

            $text = preg_replace(
                '/\s+/',
                ' ',
                html_entity_decode(strip_tags($response->body()))
            );

            $petrol = null;
            $hsd = null;

            $petrolPatterns = [
                '/price of petrol.*?(?:stands at|set at|to)\s*([0-9]{3}(?:\.[0-9]{1,2})?)/i',
                '/petrol.*?([0-9]{3}(?:\.[0-9]{1,2})?)\s*rupees per litre/i',
                '/petrol.*?(?:Rs\.?|rupees?)\s*([0-9]{3}(?:\.[0-9]{1,2})?)/i',
            ];

            $hsdPatterns = [
                '/High Speed Diesel.*?(?:stands at|set at|to)\s*([0-9]{3}(?:\.[0-9]{1,2})?)/i',
                '/High Speed Diesel.*?([0-9]{3}(?:\.[0-9]{1,2})?)\s*rupees per litre/i',
                '/HSD.*?(?:Rs\.?|rupees?)\s*([0-9]{3}(?:\.[0-9]{1,2})?)/i',
            ];

            foreach ($petrolPatterns as $pattern) {
                if (preg_match($pattern, $text, $m)) {
                    $petrol = (float) $m[1];
                    break;
                }
            }

            foreach ($hsdPatterns as $pattern) {
                if (preg_match($pattern, $text, $m)) {
                    $hsd = (float) $m[1];
                    break;
                }
            }

            if (
                $petrol >= 200 && $petrol <= 700 &&
                $hsd >= 200 && $hsd <= 700
            ) {
                return [
                    'petrol' => $petrol,
                    'hsd' => $hsd,
                ];
            }

        } catch (\Throwable $e) {
            //
        }

        return null;
    }

    private function fetchSecondaryRates(): array
    {
        $result = [];

        /*
         * PSO:
         * High Octane is market/pump based and PSO publishes it directly.
         */
        try {
            $response = Http::timeout(15)
                ->retry(2, 500)
                ->withHeaders([
                    'User-Agent' => 'Mozilla/5.0 CAHUBB Fuel Updater',
                ])
                ->get('https://psopk.com/index.php/en/fuels/fuel-prices');

            if ($response->successful()) {
                $text = preg_replace(
                    '/\s+/',
                    ' ',
                    html_entity_decode(strip_tags($response->body()))
                );

                if (
                    preg_match(
                        '/Rs\.?\s*([0-9]{3}(?:\.[0-9]{1,2})?)\/Ltr/i',
                        $text,
                        $m
                    )
                ) {
                    $value = (float) $m[1];

                    if ($value >= 300 && $value <= 700) {
                        $result['high_octane'] = $value;
                    }
                }
            }
        } catch (\Throwable $e) {
            //
        }

        /*
         * PakWheels reference:
         * LPG and Kerosene values.
         */
        try {
            $response = Http::timeout(15)
                ->retry(2, 500)
                ->withHeaders([
                    'User-Agent' => 'Mozilla/5.0 CAHUBB Fuel Updater',
                ])
                ->get(
                    'https://www.pakwheels.com/petroleum-prices-in-pakistan'
                );

            if ($response->successful()) {
                $text = preg_replace(
                    '/\s+/',
                    ' ',
                    html_entity_decode(strip_tags($response->body()))
                );

                if (
                    preg_match(
                        '/LPG.*?(?:PKR|Rs\.?)\s*([0-9]{2,3}(?:\.[0-9]{1,2})?)/i',
                        $text,
                        $m
                    )
                ) {
                    $value = (float) $m[1];

                    if ($value >= 50 && $value <= 700) {
                        $result['lpg'] = $value;
                    }
                }

                if (
                    preg_match(
                        '/Kerosene Oil.*?(?:PKR|Rs\.?)\s*([0-9]{2,3}(?:\.[0-9]{1,2})?)/i',
                        $text,
                        $m
                    )
                ) {
                    $value = (float) $m[1];

                    if ($value >= 100 && $value <= 700) {
                        $result['kerosene_oil'] = $value;
                    }
                }
            }
        } catch (\Throwable $e) {
            //
        }


        return $result;
    }
}
