<?php

$router->get('/admin/items', [ItemController::class, 'showItems'])
  ->middleware('AuthMiddleware');

$router->get('/admin/items/form', [ItemController::class, 'showForm'])
  ->middleware('AuthMiddleware');

$router->post('/admin/items/create', [ItemController::class, 'createItem'])
  ->middleware('AuthMiddleware');

$router->post('/admin/items/update', [ItemController::class, 'updateItem'])
  ->middleware('AuthMiddleware');

$router->post('/admin/items/delete', [ItemController::class, 'deleteItem'])
  ->middleware('AuthMiddleware');
