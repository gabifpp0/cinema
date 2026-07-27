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
}