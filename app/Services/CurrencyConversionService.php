<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Exception;

class CurrencyConversionService
{
    public function getRate(string $targetCurrency): float
    {
        $targetCurrency = strtoupper($targetCurrency);

        if ($targetCurrency === 'USD') {
            return 1;
        }

        return Cache::remember("exchange_rate_usd_{$targetCurrency}", now()->addHours(6), function () use ($targetCurrency) {
            $baseUrl = config('services.exchange_rate.base_url');
            $apiKey = config('services.exchange_rate.key');

            $response = Http::withoutVerifying()->timeout(10)->get("{$baseUrl}/{$apiKey}/latest/USD");

            if (! $response->successful()) {
                throw new Exception('Unable to fetch exchange rates.');
            }

            $data = $response->json();

            if (
                !isset($data['result']) ||
                $data['result'] !== 'success' ||
                !isset($data['conversion_rates'][$targetCurrency])
            ) {
                throw new Exception('Invalid currency code or exchange API response.');
            }

            return (float) $data['conversion_rates'][$targetCurrency];
        });
    }

    public function convert(float $amount, string $targetCurrency): float
    {
        $rate = $this->getRate($targetCurrency);

        return round($amount * $rate, 2);
    }
}