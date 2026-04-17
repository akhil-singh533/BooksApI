<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    public function register(Request $req)
    {
        $req->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8'
        ]);

        try {
            $user = User::create([
                'name' => $req->name,
                'email' => $req->email,
                'password' => Hash::make($req->password)
            ]);

            return response()->json([
                'status' => true,
                'msg' => 'registered',
                'user' => $user
            ], 201);

        } catch (\Exception $e) {
            Log::error('Register Error: '.$e->getMessage());

            return response()->json([
                'status' => false,
                'msg' => 'something went wrong'
            ], 500);
        }
    }

    public function login(Request $req)
    {
        $req->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        try {
            if (!$token = auth('api')->attempt($req->only('email', 'password'))) {
                return response()->json([
                    'status' => false,
                    'error' => 'invalid credentials'
                ], 401);
            }

            return response()->json([
                'status' => true,
                'token' => $token,
                'type' => 'bearer',
                'expires_in' => auth('api')->factory()->getTTL() * 60,
                'user' => auth('api')->user()
            ]);

        } catch (\Exception $e) {
            Log::error('Login Error: '.$e->getMessage());

            return response()->json([
                'status' => false,
                'msg' => 'login failed'
            ], 500);
        }
    }

    public function profile()
    {
        return response()->json([
            'status' => true,
            'user' => auth('api')->user()
        ]);
    }

    public function logout()
    {
        auth('api')->logout();

        return response()->json([
            'status' => true,
            'msg' => 'logged out'
        ]);
    }
}