<?php

namespace App\Http\Controllers;

use App\Models\Hedgehog;
use App\Http\Requests\StoreHedgehogRequest;
use App\Http\Requests\UpdateHedgehogRequest;
use App\Http\Resources\HedgehogResource;

class HedgehogController extends Controller
{
    public function index()
    {
        $hedgehogs = Hedgehog::with('user')->get();
        return HedgehogResource::collection($hedgehogs);
    }

    public function store(StoreHedgehogRequest $request)
    {
        $data = $request->validated();

        if (isset($data['species']) && !isset($data['specie'])) {
            $data['specie'] = $data['species'];
        }
        if (isset($data['specie']) && !isset($data['species'])) {
            $data['species'] = $data['specie'];
        }

        $hedgehog = $request->user()->hedgehogs()->create($data);

        return response()->json([
            'message' => 'Erizo registrado con éxito',
            'data' => new HedgehogResource($hedgehog)
        ], 201);
    }

    public function show($id)
    {
        $hedgehog = Hedgehog::with('user')->find($id);

        if (!$hedgehog) {
            return response()->json(['message' => 'Erizo no encontrado'], 404);
        }

        return new HedgehogResource($hedgehog);
    }

    public function update(UpdateHedgehogRequest $request, $id)
    {
        $hedgehog = Hedgehog::find($id);

        if (!$hedgehog) {
            return response()->json(['message' => 'Erizo no encontrado'], 404);
        }

        $hedgehog->update($request->validated());

        return response()->json([
            'message' => 'Erizo actualizado con éxito',
            'data' => new HedgehogResource($hedgehog)
        ], 200);
    }

    public function destroy(Hedgehog $hedgehog)
    {
        $hedgehog->delete();

        return response()->json([
            'message' => 'Erizo eliminado correctamente'
        ], 200);
    }
}