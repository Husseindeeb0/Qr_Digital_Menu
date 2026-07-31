<?php

require_once __DIR__ . '/Route.php';

class Router
{
  private array $routes = [];

  public function get(string $uri, array $action): Route
  {
    return $this->addRoute('GET', $uri, $action);
  }

  public function post(string $uri, array $action): Route
  {
    return $this->addRoute('POST', $uri, $action);
  }

  public function put(string $uri, array $action): Route
  {
    return $this->addRoute('PUT', $uri, $action);
  }

  public function delete(string $uri, array $action): Route
  {
    return $this->addRoute('DELETE', $uri, $action);
  }

  private function addRoute(string $method, string $uri, array $action): Route
  {
    $route = new Route($method, $uri, $action);

    $this->routes[] = $route;

    return $route;
  }

  public function dispatch(string $uri, string $method, PDO $pdo): void
  {
    $path = parse_url($uri, PHP_URL_PATH);
    $basePath = parse_url($_ENV['APP_URL'], PHP_URL_PATH);

    if ($basePath && str_starts_with($path, $basePath)) {
      $path = substr($path, strlen($basePath));
    }

    $path = $path ?: '/';

    if ($method === 'POST' && isset($_POST['_method'])) {
      $method = strtoupper($_POST['_method']);
    }

    foreach ($this->routes as $route) {

      if (
        $route->method === strtoupper($method)
        && $route->uri === $path
      ) {

        if ($route->middleware) {
          require_once __DIR__ . "/middlewares/{$route->middleware}.php";

          $route->middleware::handle();
        }

        [$controller, $action] = $route->action;

        require_once __DIR__ . "/controllers/{$controller}.php";

        $controller = new $controller($pdo);

        $controller->$action();

        return;
      }
    }
    http_response_code(404);
    echo "404 - Page Not Found";
  }
}