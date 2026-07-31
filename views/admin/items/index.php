<?php require_once __DIR__ . '/../../layouts/header.php'; ?>

<main class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold m-0"><i class="bi bi-egg-fried me-2 text-primary"></i>Menu Items</h2>
    <a href="<?php echo url('/admin/items/form'); ?>" class="btn btn-primary">
      <i class="bi bi-plus-circle me-1"></i> Add Menu Item
    </a>
  </div>

  <div class="card shadow-sm">
    <div class="card-body p-0">
      <?php if (!empty($items)): ?>

        <!-- Mobile View -->
        <div class="d-md-none divide-y">
          <?php foreach ($items as $item): ?>
            <div class="p-3 border-bottom">
              <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
                <div class="d-flex align-items-center gap-3">
                  <?php if (!empty($item['image'])): ?>
                    <img src="<?php echo htmlspecialchars(url($item['image'])); ?>" alt="Item Image" class="rounded object-fit-cover shadow-sm flex-shrink-0" style="width: 55px; height: 55px;">
                  <?php else: ?>
                    <div class="bg-light rounded d-flex align-items-center justify-content-center text-muted flex-shrink-0" style="width: 55px; height: 55px;">
                      <i class="bi bi-egg-fried opacity-50 fs-4"></i>
                    </div>
                  <?php endif; ?>
                  <div>
                    <h6 class="fw-bold text-dark mb-1"><?php echo htmlspecialchars($item['name']); ?></h6>
                    <span class="badge bg-secondary-subtle text-secondary rounded-pill px-2 py-1 small me-1">
                      <?php echo htmlspecialchars($item['category_title'] ?? 'Uncategorized'); ?>
                    </span>
                    <strong class="text-danger small">$<?php echo number_format($item['price'], 2); ?></strong>
                  </div>
                </div>

                <div class="d-flex align-items-center gap-1">
                  <a href="<?php echo url('/admin/items/form?id=' . $item['id']); ?>" class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-pencil"></i>
                  </a>
                  <form action="<?php echo url('/admin/items/delete'); ?>" method="POST" onsubmit="return confirm('Are you sure you want to delete this menu item?');" class="m-0">
                    <input type="hidden" name="id" value="<?php echo $item['id']; ?>">
                    <button type="submit" class="btn btn-outline-danger btn-sm">
                      <i class="bi bi-trash"></i>
                    </button>
                  </form>
                </div>
              </div>

              <div class="d-flex align-items-center justify-content-between pt-1">
                <p class="text-secondary small mb-0 text-truncate me-2" style="max-width: 220px;">
                  <?php echo htmlspecialchars($item['description'] ?? ''); ?>
                </p>
                <?php if ($item['available']): ?>
                  <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2 py-1 small flex-shrink-0">Available</span>
                <?php else: ?>
                  <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-2 py-1 small flex-shrink-0">Sold Out</span>
                <?php endif; ?>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

        <!-- Desktop View -->
        <div class="table-responsive d-none d-md-block">
          <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th class="ps-4" style="width: 100px;">Image</th>
                <th>Item Name</th>
                <th>Category</th>
                <th>Price</th>
                <th class="text-center" style="width: 130px;">Status</th>
                <th class="text-end pe-4" style="width: 180px;">Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($items as $item): ?>
                <tr>
                  <td class="ps-4">
                    <?php if (!empty($item['image'])): ?>
                      <img src="<?php echo htmlspecialchars(url($item['image'])); ?>" alt="Item Image" class="rounded object-fit-cover shadow-sm" style="width: 60px; height: 60px;">
                    <?php else: ?>
                      <div class="bg-light rounded d-flex align-items-center justify-content-center text-muted" style="width: 60px; height: 60px;">
                        <i class="bi bi-egg-fried opacity-50 fs-4"></i>
                      </div>
                    <?php endif; ?>
                  </td>
                  <td>
                    <div class="fw-bold text-dark mb-1"><?php echo htmlspecialchars($item['name']); ?></div>
                    <div class="text-secondary small text-truncate" style="max-width: 300px;">
                      <?php echo htmlspecialchars($item['description'] ?? ''); ?>
                    </div>
                  </td>
                  <td>
                    <span class="badge bg-secondary-subtle text-secondary rounded-pill px-3 py-1"><?php echo htmlspecialchars($item['category_title'] ?? 'Uncategorized'); ?></span>
                  </td>
                  <td>
                    <strong class="text-danger">$<?php echo number_format($item['price'], 2); ?></strong>
                  </td>
                  <td class="text-center">
                    <?php if ($item['available']): ?>
                      <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-1">Available</span>
                    <?php else: ?>
                      <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-3 py-1">Sold Out</span>
                    <?php endif; ?>
                  </td>
                  <td class="text-end pe-4">
                    <div class="d-inline-flex gap-2">
                      <a href="<?php echo url('/admin/items/form?id=' . $item['id']); ?>" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-pencil"></i>
                      </a>
                      
                      <form action="<?php echo url('/admin/items/delete'); ?>" method="POST" onsubmit="return confirm('Are you sure you want to delete this menu item?');" class="m-0">
                        <input type="hidden" name="id" value="<?php echo $item['id']; ?>">
                        <button type="submit" class="btn btn-outline-danger btn-sm">
                          <i class="bi bi-trash"></i>
                        </button>
                      </form>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php else: ?>
        <div class="text-center py-5">
          <i class="bi bi-egg-fried text-muted opacity-50 mb-3 fs-2"></i>
          <h5 class="fw-bold text-secondary">No Menu Items Found</h5>
          <p class="text-muted small">Add your first menu item to populate your digital menu.</p>
          <a href="<?php echo url('/admin/items/form'); ?>" class="btn btn-primary btn-sm mt-2">
            <i class="bi bi-plus-circle me-1"></i> Add Menu Item
          </a>
        </div>
      <?php endif; ?>
    </div>
  </div>
</main>

<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>
