<?php

require_once __DIR__ . '/../models/Business.php';
require_once __DIR__ . '/../helpers/Session.php';
require_once __DIR__ . '/../helpers/ImageUploader.php';
require_once __DIR__ . '/../helpers/Url.php';

class BusinessController
{
  private Business $businessModel;

  public function __construct(PDO $pdo)
  {
    $this->businessModel = new Business($pdo);
  }

  public function showBusiness(): void
  {
    $business = $this->businessModel->findFirst();

    require_once __DIR__ . '/../../views/admin/business/index.php';
    exit;
  }

  public function showForm(): void
  {
    $business = $this->businessModel->findFirst();

    require_once __DIR__ . '/../../views/admin/business/form.php';
    exit;
  }

  public function saveBusiness(): void
  {
    $name = trim($_POST['name'] ?? '');
    if (empty($name)) {
      Session::setFlash('error', 'Business name is required!');
      header('Location: ' . url('/admin/business/edit'));
      exit;
    }

    $existing = $this->businessModel->findFirst();
    $currentLogo = $existing['logo'] ?? null;

    // Handle logo upload
    $uploadError = null;
    $logoPath = ImageUploader::handle('logo', 'logo', $currentLogo, $uploadError);

    if ($uploadError !== null) {
      Session::setFlash('error', $uploadError);
      header('Location: ' . url('/admin/business/edit'));
      exit;
    }

    $data = [
      'name'        => $name,
      'description' => trim($_POST['description'] ?? ''),
      'phone'       => trim($_POST['phone'] ?? ''),
      'address'     => trim($_POST['address'] ?? ''),
      'logo'        => $logoPath ?? '',
    ];

    if ($existing) {
      $this->businessModel->update($existing['id'], $data);
      Session::setFlash('success', 'Business settings updated successfully!');
    } else {
      $this->businessModel->create($data);
      Session::setFlash('success', 'Business settings created successfully!');
    }

    header('Location: ' . url('/admin/business'));
    exit;
  }
}