<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class PetSearchClient
{
    private string $base;
    private string $token;

    public function __construct()
    {
        // Try config(), then env(), then sane defaults
        $this->base  = (string) (config('services.petsearch.base')
            ?? env('PETSEARCH_BASE')
            ?? 'http://127.0.0.1:8001');

        $this->token = (string) (config('services.petsearch.token')
            ?? env('PETSEARCH_TOKEN')
            ?? 'dev-secret');
    }

    private function client()
    {
        return Http::withHeaders(['X-Token' => $this->token])->acceptJson()->asJson();
    }

    public function upsert(array $payload): array
    {
        return $this->client()->post($this->base . '/index/upsert', $payload)->throw()->json();
    }

    public function search(array $payload): array
    {
        return $this->client()->post($this->base . '/search', $payload)->throw()->json();
    }
}
