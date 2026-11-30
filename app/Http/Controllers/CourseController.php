<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Academy;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::all();

        return response()->json($courses, 200);
    }

    public function store(Request $request)
    {
        $request->validate([
            'academy_id'        => 'required|exists:academies,id',
            'name'              => 'required|string|max:255',
            'description'       => 'nullable|string',
            'start_date'        => 'required|date',
            'end_date'          => 'required|date|after:start_date',
            'capacity'          => 'required|integer|min:1'
        ]);

        $academy = Academy::find($request->academy_id);

        if ($academy->user_id != $request->user()->id) {
            return response()->json([
                'message'   => 'No tienes permisos para crear cursos en esta academia'
            ], 403);
        }

        $course = Course::create([
            'academy_id'        => $request->academy_id,
            'name'              => $request->name,
            'description'       => $request->description,
            'start_date'        => $request->start_date,
            'end_date'          => $request->end_date,
            'capacity'          => $request->capacity
        ]);

        return response()->json($course, 201);
    }

    public function show(string $id)
    {
        $course = Course::find($id);

        if (!$course) {
            return response()->json([
                'message'   => 'Curso no encontrado'
            ], 404);
        }

        return response()->json($course, 200);
    }

    public function update(Request $request, string $id)
    {
        $course = Course::find($id);

        if (!$course) {
            return response()->json([
                'message'   => 'Curso no encontrado'
            ], 404);
        }

        $academy = Academy::find($course->academy_id);

        if ($academy->user_id != $request->user()->id) {
            return response()->json([
                'message'   => 'No tienes permisos para modificar este curso'
            ], 403);
        }

        $request->validate([
            'name'              => 'sometimes|required|string|max:255',
            'description'       => 'nullable|string',
            'start_date'        => 'sometimes|required|date',
            'end_date'          => 'sometimes|required|date|after:start_date',
            'capacity'          => 'sometimes|required|integer|min:1'
        ]);

        $course->update($request->only([
            'name',
            'description',
            'start_date',
            'end_date',
            'capacity'
        ]));

        return response()->json($course, 200);
    }

    public function destroy(Request $request, string $id)
    {
        $course = Course::find($id);

        if (!$course) {
            return response()->json([
                'message'   => 'Curso no encontrado'
            ], 404);
        }

        $academy = Academy::find($course->academy_id);

        if ($academy->user_id != $request->user()->id) {
            return response()->json([
                'message'   => 'No tienes permisos para eliminar este curso'
            ], 403);
        }

        $course->delete();

        return response()->json([
            'message'   => 'Curso eliminado correctamente'
        ], 200);
    }

    public function students(string $id)
    {
        $course = Course::find($id);

        if (!$course) {
            return response()->json([
                'message'   => 'Curso no encontrado'
            ], 404);
        }

        $students = $course->students;

        return response()->json($students, 200);
    }
}
