<?php require_once __DIR__ . '/../../layouts/header.php'; ?>

<main class="container py-4">
  <div class="row mb-4">
    <div class="col-12">
      <div class="card bg-dark text-white overflow-hidden p-4 shadow">
        <div class="d-md-flex justify-content-between align-items-center">
          <div>
            <h2 class="fw-bold mb-1">Hello, <?php echo htmlspecialchars($_SESSION['admin_name'] ?? 'Administrator'); ?>!</h2>
            <p class="text-light-50 mb-0 opacity-75">Welcome to your QR Digital Menu Admin Dashboard.</p>
          </div>
          <div class="mt-3 mt-md-0">
            <a href="<?php echo url('/admin/business/edit'); ?>" class="btn btn-primary btn-sm">
              <i class="bi bi-pencil-square"></i> Edit Business Settings
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="row g-4">
    <!-- Business Settings Card -->
    <div class="col-md-6 col-lg-4">
      <div class="card h-100 border-0 shadow-sm transition-transform hover-translate">
        <div class="card-body p-4">
          <div class="bg-primary text-white d-inline-flex p-3 rounded-3 mb-3">
            <i class="bi bi-shop fs-4"></i>
          </div>
          <h4 class="fw-bold">Business Settings</h4>
          <p class="text-muted small">Update your store name, descriptions, contact info, logo, and store addresses.</p>
          <a href="<?php echo url('/admin/business'); ?>" class="btn btn-outline-primary btn-sm mt-2">
            Manage Settings <i class="bi bi-arrow-right"></i>
          </a>
        </div>
      </div>
    </div>

    <!-- Categories Card (Stub) -->
    <div class="col-md-6 col-lg-4">
      <div class="card h-100 border-0 shadow-sm transition-transform hover-translate">
        <div class="card-body p-4">
          <div class="bg-success text-white d-inline-flex p-3 rounded-3 mb-3">
            <i class="bi bi-grid-3x3-gap-fill fs-4"></i>
          </div>
          <h4 class="fw-bold">Categories</h4>
          <p class="text-muted small">Create, order, and organize menu categories to keep your menu structured.</p>
          <a href="<?php echo url('/admin/categories'); ?>" class="btn btn-outline-success btn-sm mt-2">
            Manage Categories <i class="bi bi-arrow-right"></i>
          </a>
        </div>
      </div>
    </div>

    <!-- Items Card (Stub) -->
    <div class="col-md-6 col-lg-4">
      <div class="card h-100 border-0 shadow-sm transition-transform hover-translate">
        <div class="card-body p-4">
          <div class="bg-info text-white d-inline-flex p-3 rounded-3 mb-3">
            <i class="bi bi-egg-fried fs-4"></i>
          </div>
          <h4 class="fw-bold">Menu Items</h4>
          <p class="text-muted small">Add items, set prices, descriptions, images, and mark availability status.</p>
          <a href="<?php echo url('/admin/items'); ?>" class="btn btn-outline-info btn-sm mt-2">
            Manage Menu Items <i class="bi bi-arrow-right"></i>
          </a>
        </div>
      </div>
    </div>
  </div>
</main>

<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>
