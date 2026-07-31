<?php

class Item
{
  private PDO $pdo;

  public function __construct(PDO $pdo)
  {
    $this->pdo = $pdo;
  }

  public function create(array $data): int
  {
    $stmt = $this->pdo->prepare("
      INSERT INTO menu_items (category_id, name, description, price, image, available)
      VALUES (:category_id, :name, :description, :price, :image, :available)
    ");

    $stmt->execute([
      ':category_id' => $data['category_id'],
      ':name' => $data['name'],
      ':description' => $data['description'],
      ':price' => $data['price'],
      ':image' => $data['image'],
      ':available' => $data['available']
    ]);

    return (int) $this->pdo->lastInsertId();
  }

  public function findById(int $id): array|false
  {
    $stmt = $this->pdo->prepare("
      SELECT *
      FROM menu_items
      WHERE id = ?
    ");

    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
  }

  public function update(int $id, array $data): bool
  {
    $stmt = $this->pdo->prepare("
      UPDATE menu_items
      SET category_id = :category_id,
          name = :name,
          description = :description,
          image = :image,
          price = :price,
          available = :available
      WHERE id = :id
    ");

    $stmt->execute([
      ':category_id' => $data['category_id'],
      ':name' => $data['name'],
      ':description' => $data['description'],
      ':price' => $data['price'],
      ':image' => $data['image'],
      ':available' => $data['available'],
      ':id' => $id
    ]);

    return $stmt->rowCount() > 0;
  }

  public function delete(int $id): bool
  {
    $stmt = $this->pdo->prepare("
      DELETE FROM menu_items
      WHERE id = ?
    ");

    $stmt->execute([$id]);

    return $stmt->rowCount() > 0;
  }

  public function findAll(): array
  {
    $stmt = $this->pdo->query("
      SELECT menu_items.*, categories.title AS category_title
      FROM menu_items
      INNER JOIN categories ON menu_items.category_id = categories.id
      ORDER BY categories.display_order ASC, menu_items.name ASC
    ");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }

  public function findByCategoryId(int $categoryId): array
  {
    $stmt = $this->pdo->prepare("
      SELECT *
      FROM menu_items
      WHERE category_id = ?
    ");

    $stmt->execute([$categoryId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }
}