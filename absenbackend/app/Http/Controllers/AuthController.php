<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;

class AuthController extends Controller
{
    /**
     * Register a new user.
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'username' => 'required|string|unique:users',
            'password' => 'required|string|min:8',
            'name' => 'required|string|max:255',
            'nik' => 'required|string|max:255',
            'kode' => 'required|string|max:255',
            'profil_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 400);
        }

        // Create user
        $user = User::create([
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'name' => $request->name,
            'nik' => $request->nik,
            'kode' => $request->kode,
            'profil_image' => $request->hasFile('profil_image') ? $request->file('profil_image')->store('profiles', 'public') : null,
        ]);

        // Return response
        return response()->json(['message' => 'User registered successfully!'], 201);
    }

    /**
     * Login an existing user.
     */
    public function login(Request $request)
{
    // Validate input
    $validator = Validator::make($request->all(), [
        'username' => 'required|string',
        'password' => 'required|string|min:8',
    ]);

    if ($validator->fails()) {
        return response()->json(['error' => $validator->errors()], 400);
    }

    // Attempt login using provided username and password
    if (Auth::attempt(['username' => $request->username, 'password' => $request->password])) {
        
        // Use $request->user() to get the authenticated user
        $user = $request->user();  // This retrieves the authenticated user

        // Generate Sanctum token using the user's email (or any unique identifier) as the token name
        $token = $user->createToken($user->email . '_Token')->plainTextToken;

        return response()->json([
            'message' => 'Login successful',
            'token' => $token
        ], 200);
    } else {
        return response()->json(['error' => 'Unauthorized'], 401);
    }
}

    

    /**
     * Logout the user (revoke token).
     */
    public function logout(Request $request)
    {
        $request->user()->tokens->each(function ($token) {
            $token->delete();
        });

        return response()->json(['message' => 'Logged out successfully'], 200);
    }
}
