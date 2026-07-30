<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use Throwable;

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

    public function salvar(array $data): Movie
    {
        DB::beginTransaction();

        try {
            
            $movie = new Movie();

            $movie->nome = $data['nome'];
            $movie->descricao = $data['descricao'] ?? null;
            $movie->data_lancamento = $data['data_lancamento'] ?? null;
            $movie->diretor = $data['diretor'] ?? null;
            $movie->genero = $data['genero'] ?? null;
            
            $movie->save();

            DB::commit();

            return $movie;

        } catch (Throwable $execption) {
            DB::rollbacK();

            throw $exception;
        }
    }

}