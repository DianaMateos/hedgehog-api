<?php

namespace App\Http\Controllers;

use App\Models\Species;
use Illuminate\Http\Request;

class SpeciesController extends Controller
{
    public function index()
    {
        $species = Species::orderBy('id', 'asc')->get();
        return response()->json($species, 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string',
            'cientifico' => 'required|string',
            'categoria' => 'nullable|string',
            'descripcion' => 'required|string',
            'dificultad' => 'nullable|string',
            'esperanza_vida' => 'nullable|string',
            'temperatura' => 'nullable|string',
            'peso_promedio' => 'nullable|string',
            'alimentacion' => 'nullable|string',
            'origen' => 'nullable|string',
        ]);

        $species = Species::create($validated);

        return response()->json($species, 201);
    }

    public function update(Request $request, $id)
    {
        $species = Species::find($id);

        if (!$species) {
            return response()->json(['message' => 'Especie no encontrada'], 404);
        }

        $species->update($request->all());

        return response()->json($species, 200);
    }

    public function destroy($id)
    {
        $species = Species::find($id);

        if (!$species) {
            return response()->json(['message' => 'Especie no encontrada'], 404);
        }

        $species->delete();

        return response()->json(['message' => 'Especie eliminada correctamente'], 200);
    }
}