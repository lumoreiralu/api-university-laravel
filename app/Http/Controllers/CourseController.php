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

        CourseModel::create([
            'nombre_materia' => $request->nombre_materia,
            'nombre_profesor' => $request->nombre_profesor,
            'id_carrera' => $request->id_carrera,
        ]);

        return response()->json("Curso creado", 200);
    }

    public function deleteCourse($id) {
        CourseModel::destroy($id);
        return response()->json('Course deleted successfully', 200);
    }


    public function updateCourse(Request $request, $id) {
        $course = CourseModel::findOrFail($id);

        $course->update($request->all());

        return response()->json('Course updated successfully', 200);
    }
}
