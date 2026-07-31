<?php

$router->get('/login', [AuthController::class, 'showLogin']);

$router->post('/login', [AuthController::class, 'login']);

$router->post('/logout', [AuthController::class, 'logout'])
  ->middleware('AuthMiddleware');

$router->get('/dashboard', [AuthController::class, 'showDashboard'])
  ->middleware('AuthMiddleware');