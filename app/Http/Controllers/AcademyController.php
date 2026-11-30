<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Academy;
class AcademyController extends Controller
{
    public function index()
    {
        $academies = Academy::all();

        return response()->json($academies, 200);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'          => 'required|string|max:255',
            'description'   => 'nullable|string',
            'address'       => 'required|string|max:255',
            'phone'         => 'required|string|max:20',
            'email'         => 'required|email',
        ]);

        $academy = Academy::create([
            'user_id'       => $request->user()->id,
            'name'          => $request->name,
            'description'   => $request->description,
            'address'       => $request->address,
            'phone'         => $request->phone,
            'email'         => $request->email,
        ]);

        return response()->json([
            'message'   => 'Academia creada correctamente',
            'academy'   => $academy
        ], 201);
    }

    public function show(string $id)
    {
        $academy = Academy::find($id);

        if (!$academy) {
            return response()->json([
                'message'   => 'Academia no encontrada'
            ], 404);
        }

        return response()->json($academy, 200);
    }

    public function update(Request $request, string $id)
    {
        $academy = Academy::find($id);

        if (!$academy) {
            return response()->json([
                'message'   => 'Academia no encontrada'
            ], 404);
        }

        if ($academy->user_id != $request->user()->id) {
            return response()->json([
                'message'   => 'No tienes permiso para modificar esta academia'
            ], 403);
        }

        $request->validate([
            'name'          => 'sometimes|required|string|max:255',
            'description'   => 'nullable|string',
            'address'       => 'sometimes|required|string|max:255',
            'phone'         => 'sometimes|required|string|max:20',
            'email'         => 'sometimes|required|email',
        ]);

        $academy->update($request->all());

        return response()->json([
            'message'   => 'Academia actualizada correctamente',
            'academy'   => $academy
        ], 200);
    }

    public function destroy(Request $request, string $id)
    {
        $academy = Academy::find($id);

        if (!$academy) {
            return response()->json([
                'message'   => 'Academia no encontrada'
            ], 404);
        }

        if ($academy->user_id != $request->user()->id) {
            return response()->json([
                'message'   => 'No tienes permiso para eliminar esta academia'
            ], 403);
        }

        $academy->delete();

        return response()->json([
            'message'   => 'Academia eliminada correctamente'
        ], 200);
    }

    public function courses(string $id)
    {
        $academy = Academy::find($id);

        if (!$academy) {
            return response()->json([
                'message'   => 'Academia no encontrada'
            ], 404);
        }

        $courses = $academy->courses;

        return response()->json($courses, 200);
    }
}