<?php

namespace App\Http\Controllers;

abstract class Controller
{
    public function success($messge, $data, $code = 200)
    {
        return response()->json([
            "success" => true,
            "message" => $messge,
            "data" => $data
        ], $code);
    }

    public function failed($messge, $code)
    {
        return response()->json([
            "success" => false,
            "message" => $messge,
        ], $code);
    }
  
}
