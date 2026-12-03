<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;

class HealthCheckController extends Controller
{
    public function __invoke(): JsonResponse
    {
        return response()->json([
            'status' => 'OK',
            'system' => 'RouteWise — GPS-навігатор',
            'version' => '0.9.0',
            'timestamp' => now()->toISOString(),
        ]);
    }
}
