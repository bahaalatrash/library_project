<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function __construct(protected UserService $userService){}


  public function index()
    {
        $users = $this->userService->index();
        return view('users.index', compact('users'));
    }

    public function show(User $user)
    {
        $user = $this->userService->show($user);
        return view('users.show', compact('user'));
    }

}
