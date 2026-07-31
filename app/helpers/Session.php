<?php

class Session
{
  public static function start(): void
  {
    if (session_status() === PHP_SESSION_NONE) {
      session_start();
    }
  }

  public static function login(array $admin): void
  {
    self::start(); // Makes sure the session started

    session_regenerate_id(true); // Generates new session ID

    $_SESSION['admin_id'] = $admin['id'];
    $_SESSION['admin_name'] = $admin['name'];
    $_SESSION['admin_email'] = $admin['email'];
  }

  public static function logout(): void
  {
    self::start();

    $_SESSION = [];

    session_destroy();
  }

  public static function isAuthenticated(): bool
  {
    self::start();

    return isset($_SESSION['admin_id']);
  }

  public static function setFlash(string $key, string $message): void
  {
    self::start();
    $_SESSION['flash'][$key] = $message;
  }

  public static function getFlash(string $key): ?string
  {
    self::start();
    if (isset($_SESSION['flash'][$key])) {
      $message = $_SESSION['flash'][$key];
      unset($_SESSION['flash'][$key]);
      return $message;
    }
    return null;
  }

  public static function hasFlash(string $key): bool
  {
    self::start();
    return isset($_SESSION['flash'][$key]);
  }

  public static function getAdmin(): array|false
  {
    self::start();
    if (!self::isAuthenticated()) {
      return false;
    }
    return [
      'id' => $_SESSION['admin_id'],
      'name' => $_SESSION['admin_name'],
      'email' => $_SESSION['admin_email']
    ];
  }
}