<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;


class AuthController extends Controller
{
    public function login(Request $request)
    {
        $validar = Validator::make($request->all(), [
            'name' => 'required|string',
            'email' => 'required|email',
            'password' => 'required|string|min:8',
        ]);
        if ($validar->fails()) {
            return response()->json(['errors' => $validar->errors()], 422);
        }

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Credenciales incorrectas'], 401);
        }
        $token = $user->createToken('token')->plainTextToken;

        return response()->json(['message' => 'Inicio de sesión exitoso', 'user' => $user, 'token' => $token], 200);
    }
    public function register(Request $request)
    {
        // Logic for user registration
        $validar = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
        ]);
        if ($validar->fails()) {
            return response()->json([
                'errors' => $validar->errors(),
            ], 422);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return response()->json(['message' => 'Usuario registrado', 'user' => $user], 201);
    }
    public function logout(Request $request)
    {
        // $user = $request->user()->currentAccessToken()->delete();

        $user = $request->user();
        if ($user) {
            $user->tokens()->delete();
            return response()->json(['message' => 'Token eliminado'], 200);
        }
        return response()->json(['message' => 'Usuario no autenticado'], 401);
    }
    public function yo(Request $request)
    {
        return response()->json($request->user());
    }
}
