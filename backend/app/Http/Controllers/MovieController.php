<?php

namespace App\Http\Controllers;

use App\Services\MovieService;

class MovieController extends Controller
{

    public function index(MovieService $movieService)
    {
        $movies = $movieService->listar();

        return response()->json($movies);
    }

    public function store(MovieService $movieService,Request $request)
    {
        $data = $request->validate([
            'nome' => ['required', 'string', 'max:255'],
            'descricao' => ['nullable', 'string'],
            'data_lancamento' => ['nullable', 'date'],
            'diretor' => ['nullable', 'string', 'max:255'],
            'genero' => ['nullable', 'string', 'max:255'],
            ]);

    
        $movie = $movieService->salvar($data);

        return response()->json($movie, 201);
        
    }
}