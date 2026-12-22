<?php

namespace App\Services;

use App\Models\User;

class UserService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function index(){
        return User::paginate(10);
    }

    public function show($user){
        return $user->load('borrowRequests');
    }


}
