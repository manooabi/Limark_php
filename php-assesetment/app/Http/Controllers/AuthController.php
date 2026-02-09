<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    //
//        public function login(Request $request)
//     {
//         // 1️⃣ Validate request
//         $request->validate([
//             'email' => 'required|email',
//              'password' => 'required|string|min:6',
//         ]);

//         // 2️⃣ Find or create user
//       $user = User::firstOrCreate(
//     ['email' => $request->email],
//     [
//         'name' => $request->name ?? 'API User',
//         'password' => bcrypt($request->password),
//     ]
// );

//         // 3️⃣ Create API token
//         $token = $user->createToken('api-token')->plainTextToken;

//         // 4️⃣ Return response
//         return response()->json([
//             'status' => true,
//             'token' => $token
//         ]);
//     }
   public function login(Request $request)
    {
         // 1️⃣ Validate request
    try {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:6',
        ]);
    } catch (ValidationException $e) {
        return response()->json([
            'status' => false,
            'errors' => $e->errors(), // field => [messages]
        ], 422);
    }

        // 2️⃣ Find the user
        $user = User::where('email', $request->email)->first();

        // 3️⃣ Check if user exists and password is correct
        if (!$user || !Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        // 4️⃣ Revoke old tokens (optional, for security)
        $user->tokens()->delete();

        // 5️⃣ Create new API token
        $token = $user->createToken('api-token')->plainTextToken;

        // 6️⃣ Return response
        return response()->json([
            'status' => true,
            'token' => $token,
            'user' => $user
        ]);
    }
    public function register(Request $request)
{
   
      try {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:6|confirmed',
        ]);
    } catch (ValidationException $e) {
        return response()->json([
            'status' => false,
            'errors' => $e->errors() // array of field => messages
        ], 422);
    }

    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
    ]);

    $token = $user->createToken('api-token')->plainTextToken;

    return response()->json([
        'status' => true,
        'token' => $token,
        'user' => $user
    ], 201);
}
}
