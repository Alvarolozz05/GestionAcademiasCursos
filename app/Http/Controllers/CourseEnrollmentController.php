<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Academy;
use App\Models\Student;

class CourseEnrollmentController extends Controller
{
    public function enroll(Request $request, string $courseId, string $studentId)
    {
        $course = Course::find($courseId);

        if (!$course) {
            return response()->json([
                'message'   => 'Curso no encontrado'
            ], 404);
        }

        $student = Student::find($studentId);

        if (!$student) {
            return response()->json([
                'message'   => 'Estudiante no encontrado'
            ], 404);
        }

        $academy = Academy::find($course->academy_id);

        if ($academy->user_id != $request->user()->id) {
            return response()->json([
                'message'   => 'No tienes permisos para matricular estudiantes en este curso'
            ], 403);
        }

        if ($course->students()->where('student_id', $studentId)->exists()) {
            return response()->json([
                'message'   => 'El estudiante ya esta matriculado en este curso'
            ], 409);
        }

        $course->students()->attach($studentId, ['enrolled_at' => now()]);

        return response()->json([
            'message'   => 'Estudiante matriculado correctamente'
        ], 200);
    }

    public function unenroll(Request $request, string $courseId, string $studentId)
    {
        $course = Course::find($courseId);

        if (!$course) {
            return response()->json([
                'message' => 'Curso no encontrado'
            ], 404);
        }

        $academy = Academy::find($course->academy_id);

        if ($academy->user_id != $request->user()->id) {
            return response()->json([
                'message' => 'No tienes permisos para desmatricular estudiantes de este curso'
            ], 403);
        }

        if (!$course->students()->where('student_id', $studentId)->exists()) {
            return response()->json([
                'message' => 'El estudiante no esta matriculado en este curso'
            ], 404);
        }

        $course->students()->detach($studentId);

        return response()->json([
            'message' => 'Estudiante desmatriculado correctamente'
        ], 200);
    }
}