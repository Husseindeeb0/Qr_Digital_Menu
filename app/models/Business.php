<?php

class Business
{
  private PDO $pdo;

  public function __construct(PDO $pdo)
  {
    $this->pdo = $pdo;
  }

  public function create(array $data): int
  {
    $stmt = $this->pdo->prepare("
      INSERT INTO business_settings (name, description, phone, address, logo)
      VALUES (:name, :description, :phone, :address, :logo)
    ");

    $stmt->execute([
      ':name' => $data['name'],
      ':description' => $data['description'],
      ':phone' => $data['phone'],
      ':address' => $data['address'],
      ':logo' => $data['logo']
    ]);

    return (int) $this->pdo->lastInsertId();
  }

  public function findById(int $id): array|false
  {
    $stmt = $this->pdo->prepare("
      SELECT *
      FROM business_settings
      WHERE id = ?
    ");

    $stmt->execute([$id]);

    return $stmt->fetch(PDO::FETCH_ASSOC);
  }

  public function findFirst(): array|false
  {
    $stmt = $this->pdo->prepare("
      SELECT *
      FROM business_settings
      ORDER BY id ASC
      LIMIT 1
    ");

    $stmt->execute();

    return $stmt->fetch(PDO::FETCH_ASSOC);
  }

  public function update(int $id, array $data): bool
  {
    $stmt = $this->pdo->prepare("
      UPDATE business_settings
      SET name = :name,
          description = :description,
          phone = :phone,
          address = :address,
          logo = :logo
      WHERE id = :id
    ");

    $stmt->execute([
      ':name' => $data['name'],
      ':description' => $data['description'],
      ':phone' => $data['phone'],
      ':address' => $data['address'],
      ':logo' => $data['logo'],
      ':id' => $id
    ]);

    return $stmt->rowCount() > 0;
  }

  public function delete(int $id): bool
  {
    $stmt = $this->pdo->prepare("
      DELETE FROM business_settings
      WHERE id = ?
    ");

    $stmt->execute([$id]);

    return $stmt->rowCount() > 0;
  }
}