<?php

require_once __DIR__ . '/../helpers/Session.php';
require_once __DIR__ . '/../helpers/Url.php';

class AuthMiddleware
{
  public static function handle(): void
  {
    if (!Session::isAuthenticated()) {
      header('Location: ' . url('/login'));
      exit;
    }
  }
}