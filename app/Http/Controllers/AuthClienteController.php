<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;

use Illuminate\Support\Str;

class AuthClienteController extends Controller
{
    public function register(Request $request)
{
    $request->validate([
        'nombre' => 'required',
        'email' => 'required|email|unique:clientes',
        'password' => 'required|min:6'
    ]);

    $cliente = Cliente::create([
        'nombre' => $request->nombre,
        'email' => $request->email,
        'password' => bcrypt($request->password),
        'estado' => 1
    ]);

    return response()->json([
        'message' => 'Cliente registrado correctamente',
        'cliente' => $cliente
    ]);
}
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $cliente = Cliente::where('email', $request->email)->first();

        if (!$cliente || !Hash::check($request->password, $cliente->password)) {
            return response()->json([
                'message' => 'Credenciales incorrectas'
            ], 401);
        }

        if (!$cliente->estado) {
            return response()->json([
                'message' => 'Usuario desactivado'
            ], 403);
        }

        $token = $cliente->createToken('token_cliente')->plainTextToken;

        return response()->json([
            'token' => $token,
            'cliente' => $cliente
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Sesión cerrada'
        ]);
    }
   public function forgotPassword(Request $request)
{
    $request->validate([
        'email' => 'required|email|exists:clientes,email'
    ]);

    $status = Password::broker('clientes')->sendResetLink(
        $request->only('email')
    );

    return response()->json([
        "status"=>$status,
        "success"=>$status === Password::RESET_LINK_SENT
    ]);
}
public function resetPassword(Request $request)
{
    $request->validate([
        'email'=>'required|email',
        'password'=>'required|min:6|confirmed',
        'token'=>'required'
    ]);

    $status = Password::broker('clientes')->reset(
        $request->only('email','password','password_confirmation','token'),
        function ($cliente, $password){
            $cliente->password = Hash::make($password);
            $cliente->save();
        }
    );

    return response()->json([
        "success"=>$status == Password::PASSWORD_RESET
    ]);
}
}