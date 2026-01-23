<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CourseModel; 
use App\Models\DegreeModel;


class CourseController extends Controller
{
    
    public function showCourses(){

        $courses = CourseModel::with('carrera')->get(); 
        
        return response()->json($courses, 200);
    }

    public function showCourse($id) {
        $course = CourseModel::findOrFail($id); 
        return response()->json($course,200);
    }

    public function newCourse(Request $request) {
        $request->validate([
            'nombre_materia' => 'required',
            'nombre_profesor' => 'required',
            'id_carrera' => 'required|exists:Carrera,id_carrera',
        ]);

        $course = CourseModel::create($request->all());

        return response()->json($course, 201);
    }

    public function deleteCourse($id) {
        $course = CourseModel::find($id);
        if(!$course){
            return response()->json(['message' => 'Curso no encontrado'], 404);
        }
        $course->delete();
        return response()->json(['message' => 'Course deleted successfully' ], 200);
    }


    public function updateCourse(Request $request, $id) {
        $course = CourseModel::find($id);
        if(!$course){
            return response()->json(['message' => 'Curso no encontrado'], 404);
        }
        $request->validate([
            'nombre_materia' => 'string|max:255',
            'nombre_profesor' => 'string|max:255',
            'id_carrera' => 'exists:Carrera,id_carrera',
        ]);
        $course->update($request->all());

        return response()->json(['message' => 'Curso actualizado con exito', 'data' => $course], 200);
    }
}
