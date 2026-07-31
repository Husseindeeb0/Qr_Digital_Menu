<?php

$router->get('/admin/categories', [CategoryController::class, 'showCategories'])
  ->middleware('AuthMiddleware');

$router->get('/admin/categories/form', [CategoryController::class, 'showForm'])
  ->middleware('AuthMiddleware');

$router->post('/admin/categories/create', [CategoryController::class, 'createCategory'])
  ->middleware('AuthMiddleware');

$router->post('/admin/categories/update', [CategoryController::class, 'updateCategory'])
  ->middleware('AuthMiddleware');

$router->post('/admin/categories/delete', [CategoryController::class, 'deleteCategory'])
  ->middleware('AuthMiddleware');

$router->post('/admin/categories/reorder', [CategoryController::class, 'reorderCategory'])
  ->middleware('AuthMiddleware');