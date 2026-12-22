<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }


    public function register(array $data)
    {
        $user = User::create([
            'name' => $data['name'],
            'phone' => $data['phone'],
            'password' => Hash::make($data['password']),
            'role' => 'customer'
        ]);

        $token = $user->createToken('token')->plainTextToken;
        return [
            "user" => $user,
            'token' => $token
        ];
    }



    public function login(array $credentials)
    {
        $user = User::query()->where('phone', $credentials['phone'])->first();
        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            return response()->json([
                "message" => "invalid credentials",

            ], 401);
        }
        $token = $user->createToken('token')->plainTextToken;

        return [
            "user" => $user,
            'token' => $token
        ];
    }



    public function webLogin(array $credentials)
    {
          if (Auth::attempt($credentials)) {

            return true;
        } else {
            return redirect()->back();
        }
    }


    public function logout()
    {
        auth()->user()->currentAccessToken()->delete();
    }
    public function myprofile()
    {
        return auth()->user();
    }
}
