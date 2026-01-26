<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash; 
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{

    public function login(Request $request) {

        $request->validate([
            'nombre_usuario' => 'required',
            'password' => 'required',
        ]);


        $user = User::where('nombre_usuario', $request->nombre_usuario)->first();

        if(!$user || !Hash::check($request->password, $user->password)){
            return response()->json(['message' => 'Credenciales incorrectas'], 401);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Login exitoso',
            'access_token' => $token,
            'token_type' => 'Bearer',  
        ], 200);

    }

    public function register(Request $request) {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'rol' => 'required|string|rol|max:255', 
            'password' => 'required|string|min:8|confirmed', 
        ]);

        $user = Auth::create([
            'nombre' => $request->nombre,
            'password' => Hash::make($request->password), 
            'rol' => $request->rol,
        ]);

        Auth::login($user);

        return response()->json(['message'=>'¡Cuenta creada con éxito!'],200);
    }

    public function logout(Request $request) {
        Auth::logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    
        
    }

}
