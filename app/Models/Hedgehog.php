<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hedgehog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'species',
        'age',
        'description',
        'image_url',
    ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }
}