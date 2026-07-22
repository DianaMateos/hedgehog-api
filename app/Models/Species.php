<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Species extends Model
{
    use HasFactory;

    protected $table = 'species';

    protected $fillable = [
        'nombre',
        'cientifico',
        'categoria',
        'descripcion',
        'dificultad',
        'esperanza_vida',
        'temperatura',
        'peso_promedio',
        'alimentacion',
        'origen',
    ];
}