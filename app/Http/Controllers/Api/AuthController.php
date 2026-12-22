<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Services\AuthService;
use Illuminate\Http\Request;

class AuthController extends Controller
{

    public function __construct(protected AuthService $authService) {}


    public function login(LoginRequest $request)
    {
        $data = $request->validated();


        $result = $this->authService->login($data);
        return response()->json([
            'message' => ' login successfully',
            'user' => $result['user'],
            'token' => $result['token']
        ], 201);
    }




    public function register(RegisterRequest $request) {

        $data = $request->validated();
        $result = $this->authService->register($data);
        return response()->json([
            'message' => 'User registered successfully',
            'user' => $result['user'],
            'token' => $result['token']
        ], 201);
    }



    public function logout()
    {
        $this->authService->logout();
        return response()->json([
            'message' => 'Logged out successfully'
        ]);
    }


    public function myprofile()
    {
        $user = $this->authService->myprofile();
        return response()->json([
            'message' => 'User profile retrieved successfully',
            'user' => $user
        ]);
    }


}
