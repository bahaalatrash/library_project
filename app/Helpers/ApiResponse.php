<?php

if (!function_exists('api_success')) {
    function api_success($message, $data = null, $code = 200, $meta = [])
    {
        return response()->json([
            "success" => true,
            "message" => $message,
            "data" => $data,
            "meta" => $meta,
        ], $code);
    }
}

if (!function_exists('api_failed')) {
    function api_failed($message, $code = 400)
    {
        return response()->json([
            "success" => false,
            "message" => $message,
            "data" => null,
            "meta" => [],
        ], $code);
    }
}
