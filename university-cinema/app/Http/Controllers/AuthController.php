<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    // Register
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150',
            'password' => 'required|string|min:8',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        if (User::where('Email', $request->email)->exists()) {
    return response()->json([
        'success' => false,
        'message' => 'Email already exists'
    ], 409);
}

        $user = User::create([
            'Name' => $request->name,
            'Email' => $request->email,
            'Password_Hash' => Hash::make($request->password),
            'Role' => 'Student',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Account created successfully',
            'data' => [
                'user' => [
                    'user_id' => $user->User_ID,
                    'name' => $user->Name,
                    'email' => $user->Email,
                    'role' => $user->Role
                ]
            ]
        ], 201);
    }

    // Login
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $user = User::where('Email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->Password_Hash)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid email or password'
            ], 401);
        }

        $token = $user->createToken('cinema-api')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login successful',
            'data' => [
                'user_id' => $user->User_ID,
                'name' => $user->Name,
                'email' => $user->Email,
                'role' => $user->Role,
                'token' => $token
            ]
        ]);
    }

    // Logout
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logout successful'
        ]);
    }
}
