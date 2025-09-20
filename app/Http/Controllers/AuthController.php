<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    // Register a new user
    public function register(Request $request)
    {
        // Use Validator instead of $request->validate()
        $validator = Validator::make($request->all(), [
            'first_name'  => 'required|string',
            'last_name'   => 'required|string',
            'middle_name' => 'required|string',
            'username'    => 'required|string|unique:users,username',
            'password'    => 'required|string|confirmed|min:6',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $user = User::create([
            'first_name'  => $request->first_name,
            'last_name'   => $request->last_name,
            'middle_name' => $request->middle_name,
            'username'    => $request->username,
            'password'    => Hash::make($request->password), // hash password
        ]);

        $token = $user->createToken($request->username, ['create_notes'])->plainTextToken;

        return response()->json([
            'message' => 'Successfully registered',
            'token'   => $token,
            'user'    => $user
        ], 201);
    }

    // Login user
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $user = User::where('username', $request->username)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'The provided credentials are incorrect.'
            ], 401);
        }

        $token = $user->createToken($user->username, ['create_notes'])->plainTextToken;

        return response()->json([
            'message' => 'Successfully logged in',
            'token'   => $token,
            'user'    => $user
        ]);
    }

    // Logout user
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'You have been logged out'
        ]);
    }
}
