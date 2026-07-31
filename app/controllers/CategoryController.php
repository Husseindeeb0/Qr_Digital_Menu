<?php

require_once __DIR__ . '/../models/Category.php';
require_once __DIR__ . '/../helpers/Session.php';
require_once __DIR__ . '/../helpers/ImageUploader.php';
require_once __DIR__ . '/../helpers/Url.php';

class CategoryController
{
  private Category $categoryModel;
  private PDO $pdo;

  public function __construct(PDO $pdo)
  {
    $this->pdo = $pdo;
    $this->categoryModel = new Category($pdo);
  }

  public function showCategories(): void
  {
    $categories = $this->categoryModel->findAll();

    require_once __DIR__ . '/../../views/admin/categories/index.php';
    exit;
  }

  public function showForm(): void
  {
    $id = (int)($_GET['id'] ?? 0);
    $category = $id > 0 ? $this->categoryModel->findById($id) : null;

    require_once __DIR__ . '/../../views/admin/categories/form.php';
    exit;
  }

  public function createCategory(): void
  {
    $title = trim($_POST['title'] ?? '');
    if (empty($title)) {
      Session::setFlash('error', 'Category title is required!');
      header('Location: ' . url('/admin/categories/create'));
      exit;
    }

    // Handle image upload
    $uploadError = null;
    $imagePath = ImageUploader::handle('image', 'categories', null, $uploadError);

    if ($uploadError !== null) {
      Session::setFlash('error', $uploadError);
      header('Location: ' . url('/admin/categories/create'));
      exit;
    }

    if ($imagePath === null) {
      Session::setFlash('error', 'Image is required!');
      header('Location: ' . url('/admin/categories'));
      exit;
    }

    $data = [
      'title' => $title,
      'image' => $imagePath,
    ];

    $created = $this->categoryModel->create($data);

    if (!$created) {
      Session::setFlash('error', 'Failed to create category!');
      header('Location: ' . url('/admin/categories'));
      exit;
    }

    Session::setFlash('success', 'Category created successfully!');
    header('Location: ' . url('/admin/categories'));
    exit;
  }

  public function updateCategory(): void
  {
    $id = (int)($_POST['id'] ?? 0);

    $category = $this->categoryModel->findById($id);
    if (!$category) {
      Session::setFlash('error', 'Category not found!');
      header('Location: ' . url('/admin/categories'));
      exit;
    }

    $title = trim($_POST['title'] ?? '');
    if (empty($title)) {
      Session::setFlash('error', 'Category title is required!');
      header('Location: ' . url('/admin/categories'));
      exit;
    }

    $uploadError = null;
    $imagePath = ImageUploader::handle('image', 'categories', $category['image'], $uploadError);

    if ($uploadError !== null) {
      Session::setFlash('error', $uploadError);
      header('Location: ' . url('/admin/categories/edit?id=' . $id));
      exit;
    }

    $data = [
      'title' => $title,
      'image' => $imagePath ?? $category['image'],
    ];

    $updated = $this->categoryModel->update($id, $data);

    if (!$updated) {
      Session::setFlash('error', 'Failed to update category!');
      header('Location: ' . url('/admin/categories'));
      exit;
    }

    Session::setFlash('success', 'Category updated successfully!');
    header('Location: ' . url('/admin/categories'));
    exit;
  }

  public function deleteCategory(): void
  {
    $id = (int)($_POST['id'] ?? 0);

    $category = $this->categoryModel->findById($id);
    if (!$category) {
      Session::setFlash('error', 'Category not found!');
      header('Location: ' . url('/admin/categories'));
      exit;
    }

    require_once __DIR__ . '/../models/Item.php';
    $itemModel = new Item($this->pdo);
    $relatedItems = $itemModel->findByCategoryId($id);

    foreach ($relatedItems as $item) {
      if (!empty($item['image'])) {
        $itemImagePath = __DIR__ . '/../../public' . $item['image'];
        if (is_file($itemImagePath)) {
          unlink($itemImagePath);
        }
      }
    }

    $deleted = $this->categoryModel->delete($id);

    if (!$deleted) {
      Session::setFlash('error', 'Failed to delete category!');
      header('Location: ' . url('/admin/categories'));
      exit;
    }

    if (!empty($category['image'])) {
      $filePath = __DIR__ . '/../../public' . $category['image'];
      if (is_file($filePath)) {
        unlink($filePath);
      }
    }

    Session::setFlash('success', 'Category deleted successfully!');
    header('Location: ' . url('/admin/categories'));
    exit;
  }

  public function reorderCategory(): void
  {
    $id = (int)($_POST['id'] ?? 0);
    $direction = trim($_POST['direction'] ?? '');

    if ($id > 0 && in_array($direction, ['up', 'down'], true)) {
      $this->categoryModel->reorder($id, $direction);
    }

    header('Location: ' . url('/admin/categories'));
    exit;
  }
}