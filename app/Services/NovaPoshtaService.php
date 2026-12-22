<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class NovaPoshtaService
{
    protected string $apiKey;
    protected string $baseUrl;

    public function __construct()
    {
        $this->apiKey = (string) (config('services.nova_poshta.api_key') ?? '');
        $this->baseUrl = (string) (config('services.nova_poshta.base_url') ?? 'https://api.novaposhta.ua/v2.0/json/');
    }

    /**
     * Отримати список міст України, де є відділення НП
     */
    public function getCities(): array
    {
        try {
            $response = Http::post($this->baseUrl, [
                'apiKey' => $this->apiKey,
                'modelName' => 'Address',
                'calledMethod' => 'getCities',
                'methodProperties' => [
                    'Page' => '1',
                    'Limit' => '150' 
                ],
            ]);

            if ($response->successful() && $response->json('success')) {
                return $response->json('data');
            }
            
            Log::error('Nova Poshta Production Cities Error: ' . $response->body());
        } catch (\Exception $e) {
            Log::error('Nova Poshta Connection Exception: ' . $e->getMessage());
        }

        return [
            ['Ref' => 'db5c88f0-391c-11dd-90d9-001a11546261', 'Description' => 'Херсон']
        ];
    }

    /**
     * Отримати ВСІ відділення та поштомати для обраного міста
     */
    public function getWarehouses(string $cityRef): array
    {
        try {
            $response = Http::post($this->baseUrl, [
                'apiKey' => $this->apiKey,
                'modelName' => 'Address',
                'calledMethod' => 'getWarehouses',
                'methodProperties' => [
                    'CityRef' => $cityRef,
                ],
            ]);

            if ($response->successful() && $response->json('success')) {
                return $response->json('data');
            }
            
            Log::error('Nova Poshta Production Warehouses Error: ' . $response->body());
        } catch (\Exception $e) {
            Log::error('Nova Poshta Warehouses Exception: ' . $e->getMessage());
        }

        return [];
    }
    public function searchCities(string $search): array
{
    if (mb_strlen($search) < 2) {
        return [];
    }

    try {
        $response = Http::post($this->baseUrl, [
            'apiKey' => $this->apiKey,
            'modelName' => 'Address',
            'calledMethod' => 'searchSettlements',
            'methodProperties' => [
                'CityName' => $search,
                'Limit' => '20' 
            ],
        ]);

        if ($response->successful() && $response->json('success')) {
            $settlements = $response->json('data.0.Addresses');
            
            if (!$settlements) return [];

            return collect($settlements)->map(function ($item) {
                return [
                    'Ref' => $item['DeliveryCity'], 
                    'Description' => $item['MainDescription'] . ' (' . $item['Area'] . ' обл.)'
                ];
            })->all();
        }
    } catch (\Exception $e) {
        Log::error('Nova Poshta City Search Error: ' . $e->getMessage());
    }

    return [];
}
}