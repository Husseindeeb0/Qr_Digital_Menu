<?php

require_once __DIR__ . '/../models/Admin.php';
require_once __DIR__ . '/../helpers/Session.php';
require_once __DIR__ . '/../helpers/Url.php';

class AuthController
{
  private Admin $adminModel;

  public function __construct(PDO $pdo)
  {
    $this->adminModel = new Admin($pdo);
  }

  public function login(): void
  {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $admin = $this->adminModel->findByEmail($email);

    if (!$admin || !password_verify($password, $admin['password'])) {
      Session::setFlash('error', 'Invalid email or password!');
      header('Location: ' . url('/login'));
      exit;
    }

    Session::login($admin);
    Session::setFlash('success', 'Logged in successfully!');
    header('Location: ' . url('/dashboard'));
    exit;
  }

  public function logout(): void
  {
    Session::logout();

    // Since the session is destroyed after logout, we need to start it again to set a flash message
    Session::start();
    Session::setFlash('success', 'Logged out successfully!');
    header('Location: ' . url('/login'));
    exit;
  }

  public function showLogin(): void
  {
    if (Session::isAuthenticated()) {
      header('Location: ' . url('/dashboard'));
      exit;
    }
    require_once __DIR__ . '/../../views/admin/auth/login.php';
    exit;
  }

  public function showDashboard(): void
  {
    require_once __DIR__ . '/../../views/admin/dashboard/index.php';
    exit;
  }
}