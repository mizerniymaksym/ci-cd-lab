<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use OpenApi\Attributes as OA;

#[OA\Info(
    version: '1.0.0',
    title: 'RouteWise API',
    description: 'REST API системи GPS-навігації RouteWise (лабораторна робота №8). Операції зміни даних вимагають Bearer-токена Sanctum.'
)]
#[OA\Server(url: '/api/v1', description: 'Локальний сервер розробки')]
#[OA\SecurityScheme(
    securityScheme: 'bearerAuth',
    type: 'http',
    scheme: 'bearer',
    bearerFormat: 'Sanctum token'
)]
abstract class Controller
{
    use AuthorizesRequests;
}
