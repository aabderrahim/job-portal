<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Role;

class AuthController extends Controller
{

 /**
 * @OA\Post(
 *     path="/api/register",
 *     summary="Register a new user",
 *     description="Create a new user account with name, email, and password confirmation.",
 *     tags={"Auth"},
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             required={"name", "email", "password", "password_confirmation"},
 *             @OA\Property(property="name", type="string", maxLength=255, example="John Doe"),
 *             @OA\Property(property="email", type="string", format="email", maxLength=255, example="john@example.com"),
 *             @OA\Property(property="password", type="string", minLength=8, example="Password123!"),
 *             @OA\Property(property="password_confirmation", type="string", example="Password123!")
 *         )
 *     ),
 *     @OA\Response(
 *         response=201,
 *         description="User registered successfully",
 *         @OA\JsonContent(
 *             @OA\Property(property="message", type="string", example="user registered successfuly"),
 *             @OA\Property(
 *                 property="user",
 *                 type="object",
 *                 @OA\Property(property="id", type="integer", example=1),
 *                 @OA\Property(property="name", type="string", example="John Doe"),
 *                 @OA\Property(property="email", type="string", example="john@example.com"),
 *                 @OA\Property(property="created_at", type="string", format="date-time", example="2025-10-23T15:45:00Z")
 *             )
 *         )
 *     ),
 *     @OA\Response(response=400, description="Validation error")
 * )
 */

    public function register(Request $request)
    {
          $request ->validate([
            'name'=>'required|string|max:255',
            'email'=>'required|string|email|max:255|unique:users,email',
            'password'=>'required|string|min:8|confirmed'
          ]);
          $user = user::create([
            'name'=> $request->name,
            'email'=> $request->email,
            'password'=> Hash::make($request->password)
          ]);
          $employerRole = Role::where('name', 'employer')->first();
          $user->roles()->attach($employerRole->id);
          return response()->json([
            'message'=>'user registered successfuly',
            'user'=>$user
          ], 201);
    }
 /**
 * @OA\Post(
 *     path="/api/login",
 *     summary="Authenticate user and return access token",
 *     description="Validates user credentials and returns a Sanctum token if successful.",
 *     tags={"Auth"},
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             required={"email", "password"},
 *             @OA\Property(property="email", type="string", format="email", example="john@example.com"),
 *             @OA\Property(property="password", type="string", format="password", example="Password123!")
 *         )
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Login successful",
 *         @OA\JsonContent(
 *             @OA\Property(property="message", type="string", example="Login successful"),
 *             @OA\Property(property="token", type="string", example="1|XyZabc123SanctumTokenHere")
 *         )
 *     ),
 *     @OA\Response(
 *         response=401,
 *         description="Invalid credentials",
 *         @OA\JsonContent(
 *             @OA\Property(property="message", type="string", example="Invalid credentials")
 *         )
 *     ),
 *     @OA\Response(
 *         response=422,
 *         description="Validation error",
 *         @OA\JsonContent(
 *             @OA\Property(property="message", type="string", example="The given data was invalid."),
 *             @OA\Property(
 *                 property="errors",
 *                 type="object",
 *                 @OA\Property(property="email", type="array", @OA\Items(type="string", example="The email field is required.")),
 *                 @OA\Property(property="password", type="array", @OA\Items(type="string", example="The password field is required."))
 *             )
 *         )
 *     )
 * )
 */
public function login(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'password' => 'required|string'
    ]);

    $user = User::where('email', $request->email)->first();

    if (!$user || !Hash::check($request->password, $user->password)) {
        return response()->json(['message' => 'Invalid credentials'], 401);
    }

    // Automatically assign 'employer' role if not already assigned
    if (!$user->hasRole('employer')) {
        $employerRole = Role::where('name', 'employer')->first();
        if ($employerRole) {
            $user->roles()->attach($employerRole->id);
        }
    }

    $token = $user->createToken('auth_token')->plainTextToken;

    return response()->json([
        'message' => 'Login successful',
        'token' => $token
    ]);
}

 /**
 * @OA\Post(
 *     path="/api/logout",
 *     summary="Logout authenticated user",
 *     description="Revokes all active tokens for the authenticated user, effectively logging them out.",
 *     tags={"Auth"},
 *     security={{"bearerAuth":{}}},
 *     @OA\Parameter(
 *         name="Authorization",
 *         in="header",
 *         required=true,
 *         description="Bearer token for authentication",
 *         @OA\Schema(type="string", example="Bearer 1|XyZabc123SanctumTokenHere")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Logout successful",
 *         @OA\JsonContent(
 *             @OA\Property(property="message", type="string", example="Logout successful")
 *         )
 *     ),
 *     @OA\Response(
 *         response=401,
 *         description="Unauthenticated",
 *         @OA\JsonContent(
 *             @OA\Property(property="message", type="string", example="Unauthenticated")
 *         )
 *     )
 * )
 */

    public function logout()
    {
        auth()->user()->tokens()->delete();
        return response()->json([
            'message' => 'Logout successful'
        ]);
    }
    public function profile(Request $request){
        return response()->json([
            'user' => $request->user()
        ]);
    }
}
