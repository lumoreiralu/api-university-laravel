<?php

namespace App\Http\Controllers;

use App\Models\DegreeModel;
use Illuminate\Http\Request;

class DegreeController extends Controller
{
    public function showDegrees()
    {
        $degrees = DegreeModel::all();
        return response()->json($degrees, 200);
    }

    public function showHome()
    {
        $degrees = DegreeModel::with('materias')->get();
        return response()->json($degrees, 200);
    }

    public function showDegree($id)
    {
        $degree = DegreeModel::with('materias')->findOrFail($id);
        if(!$degree){
            return response()->json(['message'=>'Carrera no encontrada'], 404);
        }
        return response()->json($degree);
    }


    public function updateDegree(Request $request, $id)
    {
        $degree = DegreeModel::find($id);
        if(!$degree){
            return response()->json(['message' => 'Carrera no encontrada'], 404);
        }
        $request->validate([
            'nombre_carrera' => 'required',
            'duracion' => 'required',
        ]);

        $degree->update($request->all());

        return response()->json(['message' => 'Carrera actualizada con exito', 'data' => $degree], 200);
    }

    public function deleteDegree($id)
    {
        $degree = DegreeModel::find($id);
        if(!$degree){
            return response()->json(['message'=>'Carrera no encontrada'], 404);
        }
        $degree->delete();
        return response()->json(['message'=>'Carrera eliminada'], 200);
    }


    public function newDegree(Request $request)
    {
        $request->validate([
            'nombre_carrera' => 'required',
            'duracion' => 'required',
        ]);

        $degree = DegreeModel::create($request->all());

        return response()->json($degree, 201);
    }
}