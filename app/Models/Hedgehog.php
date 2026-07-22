<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hedgehog extends Model
{
    use HasFactory;

    protected $table = 'hedgehogs';

    protected $fillable = [
        'user_id',
        'nombre',
        'name',
        'especie',
        'specie',
        'genero',
        'edad',
        'age',
        'peso',
        'estado_salud',
        'foto_url',
        'image_url',
        'descripcion',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}