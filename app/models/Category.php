<?php

class Category
{
  private PDO $pdo;

  public function __construct(PDO $pdo)
  {
    $this->pdo = $pdo;
  }

  public function create(array $data): int
  {
    $stmtMax = $this->pdo->query("SELECT COALESCE(MAX(display_order), 0) + 1 FROM categories");
    $nextOrder = (int) $stmtMax->fetchColumn();

    $stmt = $this->pdo->prepare("
      INSERT INTO categories (title, image, display_order)
      VALUES (:title, :image, :display_order)
    ");

    $stmt->execute([
      ':title' => $data['title'],
      ':image' => $data['image'],
      ':display_order' => $nextOrder
    ]);

    return (int) $this->pdo->lastInsertId();
  }

  public function findById(int $id): array|false
  {
    $stmt = $this->pdo->prepare("
      SELECT *
      FROM categories
      WHERE id = ?
    ");

    $stmt->execute([$id]);

    return $stmt->fetch(PDO::FETCH_ASSOC);
  }

  public function update(int $id, array $data): bool
  {
    $stmt = $this->pdo->prepare("
      UPDATE categories
      SET title = :title,
          image = :image
      WHERE id = :id
    ");

    $stmt->execute([
      ':title' => $data['title'],
      ':image' => $data['image'],
      ':id' => $id
    ]);

    return $stmt->rowCount() > 0;
  }

  public function delete(int $id): bool
  {
    $stmt = $this->pdo->prepare("
      DELETE FROM categories
      WHERE id = ?
    ");

    $stmt->execute([$id]);

    return $stmt->rowCount() > 0;
  }

  public function findAll(): array
  {
    $stmt = $this->pdo->query("SELECT * FROM categories ORDER BY display_order ASC, id ASC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }

  public function reorder(int $id, string $direction): bool
  {
    $current = $this->findById($id);
    if (!$current) {
      return false;
    }

    $currentOrder = (int)$current['display_order'];

    if ($direction === 'up') {
      $stmt = $this->pdo->prepare("
        SELECT * FROM categories
        WHERE display_order < ?
        ORDER BY display_order DESC, id DESC
        LIMIT 1
      ");
    } else {
      $stmt = $this->pdo->prepare("
        SELECT * FROM categories
        WHERE display_order > ?
        ORDER BY display_order ASC, id ASC
        LIMIT 1
      ");
    }

    $stmt->execute([$currentOrder]);
    $adjacent = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$adjacent) {
      return false;
    }

    // Swap display_order between current and adjacent category
    $stmtSwap1 = $this->pdo->prepare("UPDATE categories SET display_order = ? WHERE id = ?");
    $stmtSwap1->execute([$adjacent['display_order'], $current['id']]);

    $stmtSwap2 = $this->pdo->prepare("UPDATE categories SET display_order = ? WHERE id = ?");
    $stmtSwap2->execute([$currentOrder, $adjacent['id']]);

    return true;
  }
}