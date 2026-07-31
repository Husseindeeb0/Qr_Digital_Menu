<?php require_once __DIR__ . '/../../layouts/header.php'; ?>

<main class="container py-4">
  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold m-0"><i class="bi bi-shop me-2 text-primary"></i>Business Information</h2>
        <a href="<?php echo url('/admin/business/edit'); ?>" class="btn btn-primary">
          <i class="bi bi-pencil-square me-1"></i> Edit Settings
        </a>
      </div>

      <div class="card shadow-sm p-4">
        <?php if (!empty($business)): ?>
          <div class="row align-items-center mb-4">
            <div class="col-auto">
              <?php if (!empty($business['logo'])): ?>
                <img src="<?php echo htmlspecialchars(url($business['logo'])); ?>" alt="Logo" class="img-thumbnail rounded-circle shadow-sm" style="width: 100px; height: 100px; object-fit: cover;">
            <?php else: ?>
              <div class="bg-primary text-white d-flex align-items-center justify-content-center rounded-circle shadow-sm fw-bold" style="width: 100px; height: 100px; font-size: 2.5rem;">
                <?php echo strtoupper(substr($business['name'], 0, 1)); ?>
              </div>
            <?php endif; ?>
          </div>
          <div class="col">
            <h3 class="fw-bold m-0"><?php echo htmlspecialchars($business['name']); ?></h3>
            <p class="text-muted m-0"><i class="bi bi-geo-alt-fill text-danger me-1"></i><?php echo htmlspecialchars($business['address'] ?? 'No address provided'); ?></p>
          </div>
        </div>

        <hr class="opacity-10 my-4">

        <div class="row g-4">
          <div class="col-md-6">
            <h5 class="fw-semibold text-secondary small uppercase tracking-wider mb-2">Description</h5>
            <p class="text-dark bg-light p-3 rounded" style="white-space: pre-line;"><?php echo htmlspecialchars($business['description'] ?? 'No description provided.'); ?></p>
          </div>
          <div class="col-md-6">
            <div class="mb-3">
              <h5 class="fw-semibold text-secondary small uppercase tracking-wider mb-2">Contact Phone</h5>
              <p class="text-dark"><i class="bi bi-telephone me-2 text-primary"></i><?php echo htmlspecialchars($business['phone'] ?? 'Not specified'); ?></p>
            </div>
            <div>
              <h5 class="fw-semibold text-secondary small uppercase tracking-wider mb-2">Database Setup</h5>
              <p class="text-muted small"><i class="bi bi-calendar2-check me-2"></i>Created: <?php echo htmlspecialchars($business['created_at']); ?></p>
            </div>
          </div>
        </div>
      <?php else: ?>
        <div class="text-center py-5">
          <div class="text-muted mb-3"><i class="bi bi-info-circle fs-1"></i></div>
          <h4 class="fw-bold">No Business Settings Configured</h4>
          <p class="text-muted">Please configure your restaurant name, contact information, and logo to activate the digital menu.</p>
          <a href="<?php echo url('/admin/business/edit'); ?>" class="btn btn-primary mt-3">
            <i class="bi bi-plus-circle me-1"></i> Add Business Info
          </a>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>

</main>

<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>
