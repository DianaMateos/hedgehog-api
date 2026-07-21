<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreHedgehogRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'species' => 'nullable|string|max:255',
            'specie' => 'nullable|string|max:255',
            'age' => 'required|numeric',
            'description' => 'required|string',
            'image_url' => 'nullable|string',
        ];
    }
}