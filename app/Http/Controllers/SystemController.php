<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;

class SystemController extends Controller
{
    public function health(): JsonResponse
    {
        return response()->json([
            'status' => 'OK',
            'timestamp' => now(),
        ]);
    }

    public function about(): JsonResponse
    {
        return response()->json([
            'system' => 'RouteWise — GPS-навігатор',
            'version' => '0.6.0',
        ]);
    }
}
