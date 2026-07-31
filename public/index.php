<?php

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Router.php';
require_once __DIR__ . '/../app/helpers/Url.php';

$router = new Router();

require_once __DIR__ . '/../app/routes/auth.php';
require_once __DIR__ . '/../app/routes/category.php';
require_once __DIR__ . '/../app/routes/business.php';
require_once __DIR__ . '/../app/routes/item.php';
require_once __DIR__ . '/../app/routes/menu.php';

$router->dispatch(
  $_SERVER['REQUEST_URI'],
  $_SERVER['REQUEST_METHOD'],
  $pdo
);
