<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{

    // Register API
    public function register(Request $request)
    {
        $request->validate([

            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'status'  => true,
            'message' => 'User registered successfully',
            'token'   => $token,
            'user'    => $user,
        ], 201);
    }

    // Login API
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        // User::where() ka kaam hai database ke users table mein email search karna.
        $user = User::where('email', $request->email)->first();

        // Hash::check() ka kaam hai plain password ko database ke hashed password se compare karna.
        if (! $user || ! Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Invalid email or password.'],
            ]);
        }

        // createToken() ka kaam hai login/register ke baad API token generate karna.
        $token = $user->createToken('auth_token')->plainTextToken;
        return response()->json([
            'status'  => true,
            'message' => 'User logged in successfully',
            'token'   => $token,
            'user'    => $user,
        ], 200);
    }

    // Logout API
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'status'  => true,
            'message' => 'User Logged out successfully',
        ], 200);
    }

    // Logged-in User API
    public function user(Request $request)
    {
        return response()->json([
            'status'  => true,
            'message' => 'Authenticated user fetched successfully',
            'user'    => $request->user(),
        ], 200);
    }
}
