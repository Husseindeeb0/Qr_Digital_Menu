<?php

class Admin
{
  private PDO $pdo;

  public function __construct(PDO $pdo)
  {
    $this->pdo = $pdo;
  }

  public function findByEmail(string $email): array|false
  {
    $stmt = $this->pdo->prepare("
      SELECT *
      FROM admins
      WHERE email = ?
    ");

    $stmt->execute([$email]);

    return $stmt->fetch(PDO::FETCH_ASSOC);
  }
}