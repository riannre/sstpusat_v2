<?php

namespace App\Services;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

class MyAPI
{
    /**
     * Create a new class instance.
     */
    protected function endpoint(): PendingRequest
    {
        return Http::baseUrl(config('services.external_api.url'))
            ->withBasicAuth(
                config('services.external_api.username'),
                config('services.external_api.password')
            )
            ->acceptJson()
            ->timeout(10);
    }

    public function getAPI(string $path, array $params = []): Response
    {
        return $this->endpoint()->get($path, $params);
    }

    public function postAPI(string $path, array $data = []): Response
    {
        return $this->endpoint()->post($path, $data);
    }
}
