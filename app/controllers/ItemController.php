<?php

require_once __DIR__ . '/../models/Item.php';
require_once __DIR__ . '/../models/Category.php';
require_once __DIR__ . '/../helpers/Session.php';
require_once __DIR__ . '/../helpers/ImageUploader.php';
require_once __DIR__ . '/../helpers/Url.php';

class ItemController
{
  private Item $itemModel;
  private PDO $pdo;

  public function __construct(PDO $pdo)
  {
    $this->itemModel = new Item($pdo);
    $this->pdo = $pdo;
  }

  public function showItems(): void
  {
    $items = $this->itemModel->findAll();

    require_once __DIR__ . '/../../views/admin/items/index.php';
    exit;
  }

  public function showForm(): void
  {
    $id = (int)($_GET['id'] ?? 0);
    $item = $id > 0 ? $this->itemModel->findById($id) : null;

    // Load categories for dropdown select menu
    $categoryModel = new Category($this->pdo);
    $categories = $categoryModel->findAll();

    require_once __DIR__ . '/../../views/admin/items/form.php';
    exit;
  }

  public function createItem(): void
  {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = (float)($_POST['price'] ?? 0);
    $category_id = (int)($_POST['category_id'] ?? 0);
    $available = isset($_POST['available']) ? 1 : 0;

    if (empty($name) || empty($description) || empty($price) || empty($category_id)) {
      Session::setFlash('error', 'Item name, description, price and category ID are required!');
      header('Location: ' . url('/admin/items'));
      exit;
    }
    if ($price <= 0) {
      Session::setFlash('error', 'A valid price is required!');
      header('Location: ' . url('/admin/items'));
      exit;
    }

    // Handle image upload
    $uploadError = null;
    $imagePath = ImageUploader::handle('image', 'items', null, $uploadError);

    if ($uploadError !== null) {
      Session::setFlash('error', $uploadError);
      header('Location: ' . url('/admin/items'));
      exit;
    }

    if ($imagePath === null) {
      Session::setFlash('error', 'Item image is required!');
      header('Location: ' . url('/admin/items'));
      exit;
    }

    $data = [
      'category_id' => $category_id,
      'name'        => $name,
      'description' => $description,
      'price'       => $price,
      'image'       => $imagePath,
      'available'   => $available,
    ];

    $created = $this->itemModel->create($data);

    if (!$created) {
      Session::setFlash('error', 'Failed to create item!');
      header('Location: ' . url('/admin/items'));
      exit;
    }

    Session::setFlash('success', 'Item created successfully!');
    header('Location: ' . url('/admin/items'));
    exit;
  }

  public function updateItem(): void
  {
    $id = (int)($_POST['id'] ?? 0);

    $item = $this->itemModel->findById($id);
    if (!$item) {
      Session::setFlash('error', 'Item not found!');
      header('Location: ' . url('/admin/items'));
      exit;
    }

    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = (float)($_POST['price'] ?? 0);
    $category_id = (int)($_POST['category_id'] ?? 0);
    $available = isset($_POST['available']) ? 1 : 0;
    if (empty($name) || empty($description) || empty($price) || empty($category_id)) {
      Session::setFlash('error', 'Item name, description, price and category ID are required!');
      header('Location: ' . url('/admin/items'));
      exit;
    }

    $uploadError = null;
    $imagePath = ImageUploader::handle('image', 'items', $item['image'], $uploadError);

    if ($uploadError !== null) {
      Session::setFlash('error', $uploadError);
      header('Location: ' . url('/admin/items'));
      exit;
    }

    $data = [
      'category_id' => $category_id,
      'name'        => $name,
      'description' => $description,
      'price'       => $price,
      'image'       => $imagePath ?? $item['image'],
      'available'   => $available,
    ];

    $updated = $this->itemModel->update($id, $data);

    if (!$updated) {
      Session::setFlash('error', 'Failed to update item!');
      header('Location: ' . url('/admin/items'));
      exit;
    }

    Session::setFlash('success', 'Item updated successfully!');
    header('Location: ' . url('/admin/items'));
    exit;
  }

  public function deleteItem(): void
  {
    $id = (int)($_POST['id'] ?? 0);

    $item = $this->itemModel->findById($id);
    if (!$item) {
      Session::setFlash('error', 'Item not found!');
      header('Location: ' . url('/admin/items'));
      exit;
    }

    $deleted = $this->itemModel->delete($id);

    if (!$deleted) {
      Session::setFlash('error', 'Failed to delete item!');
      header('Location: ' . url('/admin/items'));
      exit;
    }

    if (!empty($item['image'])) {
      $filePath = __DIR__ . '/../../public' . $item['image'];
      if (is_file($filePath)) {
        unlink($filePath);
      }
    }

    Session::setFlash('success', 'Item deleted successfully!');
    header('Location: ' . url('/admin/items'));
    exit;
  }
}