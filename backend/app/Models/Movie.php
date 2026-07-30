<?php

namespace App\Models;   

use Illuminate\Database\Eloquent\Model;

class Movie extends Model 
{
    protected $fillable = [
        'nome',
        'descricao',
        'data_lancamento',
        'diretor',
        'genero'
    ];

    protected function casts(): array
    {
        return [
            'data_lancamento' => 'date',
        ];
    }'

}