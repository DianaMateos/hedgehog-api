<?php

namespace App\Http\Controllers;

use App\Models\Hedgehog;
use Illuminate\Http\Request;

class HedgehogController extends Controller
{
   
    public function index()
    {
        
        $erizos = Hedgehog::with('user')->orderBy('created_at', 'desc')->get();
        return response()->json($erizos, 200);
    }

    public function store(Request $request)
    {
        $userId = $request->user()?->id ?? 1;

        $name = $request->nombre ?? $request->name ?? 'Erizo';
        $specie = $request->especie ?? $request->specie ?? 'Erizo Pigmeo';
        $age = $request->edad ?? $request->age ?? 1;
        $peso = $request->peso ?? $request->weight ?? null;
        $genero = $request->genero ?? $request->gender ?? 'Macho';
        $estadoSalud = $request->estado_salud ?? 'Saludable';
        $descripcion = $request->descripcion ?? $request->description ?? null;
        $imageUrl = $request->foto_url ?? $request->image_url ?? 'https://via.placeholder.com/150';

        $erizo = Hedgehog::create([
            'user_id'      => $userId,
            'nombre'       => $name,
            'name'         => $name,
            'especie'      => $specie,
            'specie'       => $specie,
            'genero'       => $genero,
            'edad'         => $age,
            'age'          => $age,
            'peso'         => $peso,
            'estado_salud' => $estadoSalud,
            'foto_url'     => $imageUrl,
            'image_url'    => $imageUrl,
            'descripcion'  => $descripcion,
        ]);

        $erizo->load('user');

        return response()->json($erizo, 201);
    }

    public function show($id)
    {
        $erizo = Hedgehog::with('user')->find($id);

        if (!$erizo) {
            return response()->json(['message' => 'Erizo no encontrado'], 404);
        }

        return response()->json($erizo, 200);
    }

    public function update(Request $request, $id)
    {
        $erizo = Hedgehog::find($id);

        if (!$erizo) {
            return response()->json(['message' => 'Erizo no encontrado'], 404);
        }

        $user = $request->user();
        $userRole = strtolower($user?->role ?? $user?->rol ?? 'user');
        $isAdmin = ($user?->role_id == 1 || $user?->rol_id == 1 || $userRole === 'admin' || $userRole === 'administrador');

        if ($user && !$isAdmin && $erizo->user_id !== $user->id) {
            return response()->json(['message' => 'No tienes permisos para editar este erizo'], 403);
        }

        $name = $request->nombre ?? $request->name ?? $erizo->nombre;
        $specie = $request->especie ?? $request->specie ?? $erizo->especie;
        $age = $request->edad ?? $request->age ?? $erizo->edad;
        $peso = $request->peso ?? $request->weight ?? $erizo->peso;
        $genero = $request->genero ?? $request->gender ?? $erizo->genero;
        $estadoSalud = $request->estado_salud ?? $erizo->estado_salud;
        $imageUrl = $request->foto_url ?? $request->image_url ?? $erizo->foto_url;
        $descripcion = $request->descripcion ?? $erizo->descripcion;

        $erizo->update([
            'nombre'       => $name,
            'name'         => $name,
            'especie'      => $specie,
            'specie'       => $specie,
            'genero'       => $genero,
            'edad'         => $age,
            'age'          => $age,
            'peso'         => $peso,
            'estado_salud' => $estadoSalud,
            'foto_url'     => $imageUrl,
            'image_url'    => $imageUrl,
            'descripcion'  => $descripcion,
        ]);

        $erizo->load('user');

        return response()->json($erizo, 200);
    }

    public function destroy(Request $request, $id)
    {
        $erizo = Hedgehog::find($id);

        if (!$erizo) {
            return response()->json(['message' => 'Erizo no encontrado'], 404);
        }

        $user = $request->user();
        $userRole = strtolower($user?->role ?? $user?->rol ?? 'user');
        $isAdmin = ($user?->role_id == 1 || $user?->rol_id == 1 || $userRole === 'admin' || $userRole === 'administrador');

        if ($user && !$isAdmin && $erizo->user_id !== $user->id) {
            return response()->json(['message' => 'Acceso denegado: Solo administradores pueden eliminar registros'], 403);
        }

        $erizo->delete();

        return response()->json(['message' => 'Erizo eliminado correctamente'], 200);
    }
}