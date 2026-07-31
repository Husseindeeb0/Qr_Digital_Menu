<?php

$router->get('/admin/business', [BusinessController::class, 'showBusiness'])
  ->middleware('AuthMiddleware');

$router->get('/admin/business/edit', [BusinessController::class, 'showForm'])
  ->middleware('AuthMiddleware');

$router->post('/admin/business/save', [BusinessController::class, 'saveBusiness'])
  ->middleware('AuthMiddleware');