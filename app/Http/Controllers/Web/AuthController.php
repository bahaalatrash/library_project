<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\WebLoginRequest;
use App\Models\User;
use App\Services\AuthService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function __construct(protected AuthService $authService) {}
    public function login()
    {
        return view('auth.login');
    }
    public function myProfile()
    {
        return view('auth.profile');
    }
    public function log(WebLoginRequest $request)
    {
        if ($this->authService->webLogin($request->validated())) {

            return redirect()->route('dashboard');
        }
    }
    
}
