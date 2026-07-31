<?php

require_once __DIR__ . '/../models/Business.php';
require_once __DIR__ . '/../models/Category.php';
require_once __DIR__ . '/../models/Item.php';


class MenuController
{
  private Business $businessModel;
  private Category $categoryModel;
  private Item $itemModel;

  public function __construct(PDO $pdo)
  {
    $this->businessModel = new Business($pdo);
    $this->categoryModel = new Category($pdo);
    $this->itemModel = new Item($pdo);
  }

  public function showMenu(): void
  {
    $categories = $this->categoryModel->findAll();
    $business = $this->businessModel->findFirst();
    $menuUrl = rtrim($_ENV['APP_URL'] ?? 'http://localhost', '/') . '/';

    // Load only the first category's items for initial page render
    $initialItems = [];
    if (!empty($categories)) {
      $firstCategory = $categories[0];
      $initialItems = $this->itemModel->findByCategoryId((int)$firstCategory['id']);
    }

    require_once __DIR__ . '/../../views/Menu/index.php';
    exit;
  }

  public function fetchItemsByCategory(): void
  {
    $categoryId = (int)($_GET['category_id'] ?? 0);

    if ($categoryId <= 0) {
      http_response_code(400);
      header('Content-Type: application/json');
      echo json_encode(['error' => 'Invalid category ID']);
      exit;
    }

    $items = $this->itemModel->findByCategoryId($categoryId);

    header('Content-Type: application/json');
    echo json_encode($items);
    exit;
  }
}