<?php

$router->get('/', [MenuController::class, 'showMenu']);

$router->get('/menu/items', [MenuController::class, 'fetchItemsByCategory']);