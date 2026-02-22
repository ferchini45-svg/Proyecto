<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthAdminController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email'=>'required|email',
            'password'=>'required'
        ]);

        $admin = Admin::where('email',$request->email)->first();

        if(!$admin || !Hash::check($request->password,$admin->password)){
            return response()->json([
                'message'=>'Credenciales incorrectas'
            ],401);
        }

        if(!$admin->estado){
            return response()->json([
                'message'=>'Administrador desactivado'
            ],403);
        }

        $token = $admin->createToken('admin-token')->plainTextToken;

        return response()->json([
            'token'=>$token,
            'admin'=>$admin
        ]);
    }
}
