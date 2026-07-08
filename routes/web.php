<?php

use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Controllers\UserController;

return [
    [
        'method' => 'GET',
        'uri' => '/',
        'action' => [DashboardController::class, 'index'],
        'middleware' => ['auth'],
    ],
    [
        'method' => 'GET',
        'uri' => '/dashboard',
        'action' => [DashboardController::class, 'index'],
        'middleware' => ['auth'],
    ],
    [
        'method' => 'GET',
        'uri' => '/login',
        'action' => [AuthController::class, 'showLogin'],
        'middleware' => ['guest'],
    ],
    [
        'method' => 'POST',
        'uri' => '/login',
        'action' => [AuthController::class, 'login'],
        'middleware' => ['guest'],
    ],
    [
        'method' => 'POST',
        'uri' => '/logout',
        'action' => [AuthController::class, 'logout'],
        'middleware' => ['auth'],
    ],
    [
        'method' => 'GET',
        'uri' => '/users',
        'action' => [UserController::class, 'index'],
        'middleware' => ['auth', 'role:administrator'],
    ],
    [
        'method' => 'GET',
        'uri' => '/users/create',
        'action' => [UserController::class, 'create'],
        'middleware' => ['auth', 'role:administrator'],
    ],
    [
        'method' => 'POST',
        'uri' => '/users',
        'action' => [UserController::class, 'store'],
        'middleware' => ['auth', 'role:administrator'],
    ],
];