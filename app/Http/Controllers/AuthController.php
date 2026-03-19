<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Servicio web para inicio de sesión.
     * Requisito GA7-220501096: Recibe usuario y contraseña.
     */
    public function login(Request $request)
    {
        // Validamos que lleguen los datos
        $credenciales = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Si la autenticación es correcta
        if (Auth::attempt($credenciales)) {
            return response()->json([
                'mensaje' => 'Autenticación satisfactoria'
            ], 200);
        }

        // Si los datos son incorrectos
        return response()->json([
            'mensaje' => 'Error en la autenticación'
        ], 401);
    }
}
