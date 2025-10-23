<?php

// app/Http/Controllers/Api/AuthController.php

namespace App\Http\Controllers\Api;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Handle user registration.
     */
    public function register(Request $request)
    {
        try {
            // 1. Validasi Input
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users',
                'password' => 'required|string|min:8|confirmed',
            ]);

            // 2. Buat User Baru
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ]);

            // 3. Generate Token API
            $token = $user->createToken('auth_token')->plainTextToken;

            // 4. Berikan Respons Sukses
            return response()->json([
                'message' => 'User registered successfully',
                'user' => $user,
                'access_token' => $token,
                'token_type' => 'Bearer',
            ], 201);

        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        }
    }

    /**
     * Handle user login.
     */
    public function login(Request $request)
    {
        try {
            // 1. Validasi Input
            $request->validate([
                'email' => 'required|email',
                'password' => 'required',
            ]);

            // 2. Cek Kredensial (Email & Password)
            if (!Auth::attempt($request->only('email', 'password'))) {
                return response()->json([
                    'message' => 'Invalid credentials',
                ], 401);
            }

            // 3. Ambil User dan Generate Token
            $user = User::where('email', $request->email)->firstOrFail();

            // Hapus token lama dan buat token baru untuk keamanan
            $user->tokens()->delete(); 
            $token = $user->createToken('auth_token')->plainTextToken;

            // 4. Berikan Respons Sukses
            return response()->json([
                'message' => 'Login successful',
                'user' => $user,
                'access_token' => $token,
                'token_type' => 'Bearer',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        }
    }
    
    /**
     * Handle user logout.
     */
    public function logout(Request $request)
    {
        // Hapus token yang digunakan saat ini
        $request->user()->currentAccessToken()->delete(); 

        return response()->json([
            'message' => 'Successfully logged out'
        ]);
    }
}
