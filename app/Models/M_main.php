<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Http;

class M_main extends Model
{
    function getAPI($endpoint,$data){
        $response = Http::baseUrl(config('services.external_api.url'))
            ->withBasicAuth(
                config('services.external_api.username'),
                config('services.external_api.password')
            )
            ->acceptJson()
            ->timeout(10)
            ->post($endpoint, $data);

        return $response->json();
    }
}
