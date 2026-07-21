<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class HedgehogResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'species' => $this->species ?? $this->specie ?? 'Especie no especificada',
            'age' => $this->age ?? $this->age_months,
            'description' => $this->description,
            'image_url' => $this->image_url,
            'created_at' => $this->created_at,
        ];
    }
}