<?php

namespace App\Http\Controllers;

use App\Http\Requests\userRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;

class UserController extends Controller
{

    public function register(userRequest $req)
    {
        $validatedData = $req->validated();
        $user = User::create([
            'name' => $validatedData['name'],
            'email' => $validatedData['email'],
            'password' => Hash::make($validatedData['password']),
        ]);

        return response()->json(
            [
                'message' => "user create successfully ",
                'user' => $user
            ],
            201
        );
    }

    public function login(Request $req)
    {
        $req->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:6',

        ]);

        $credentials = $req->only('email', 'password');

        if (!$token = JWTAuth::attempt($credentials)) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }
        return response()->json([
            'message' => 'Login successful',
            'token' => $token

        ]);
    }

    public function update(userRequest $req, $id)
    {
        $user = User::findOrFail($id);
        $validatedData = $req->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|string',
            'password' => 'required|string',

        ]);

        $change = [];

        foreach ($validatedData as $key => $value) {

            if ($user->$key != $value) {
                $change[$key] = $value;
            }
        }

        if (empty($change)) {
            return response()->json(['message' => 'No changes detected'], 200);
        } else {
            if (isset($change['password'])) {
                $change['password'] = Hash::make($change['password']);
            }
            $user->update($change);
            return response()->json(['message' => "user update successfully", 'user' => $user], 200);
        }
    }


    public function me()
    {
        return response()->json(Auth::user());
    }

    public function logout()
    {
        Auth::logout();
        return response()->json(['message' => 'user logout successfully'], 200);
    }
}
