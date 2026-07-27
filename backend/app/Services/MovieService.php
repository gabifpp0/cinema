<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class MovieService
{
    public function listar(): array
    {
        $token = config('services.tmdb.token');
        $baseUrl = config('services.tmdb.base_url');

        //dd([
          //  'token_existe' => !empty($token),
            //'base_url' => $baseUrl,
        //]);

        $response = Http::withToken($token)
            ->acceptJson()
            ->get("{$baseUrl}/movie/popular")
            ->throw();

        return $response->json();
    }
}