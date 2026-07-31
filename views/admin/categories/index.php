<?php require_once __DIR__ . '/../../layouts/header.php'; ?>

<main class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold m-0"><i class="bi bi-grid-3x3-gap-fill me-2 text-primary"></i>Menu Categories</h2>
    <a href="<?php echo url('/admin/categories/form'); ?>" class="btn btn-primary">
      <i class="bi bi-plus-circle me-1"></i> Add Category
    </a>
  </div>

  <div class="card shadow-sm">
    <div class="card-body p-0">
      <?php if (!empty($categories)): ?>

        <!-- Mobile View -->
        <div class="d-md-none divide-y">
          <?php 
            $totalCategories = count($categories);
            foreach ($categories as $index => $cat): 
          ?>
            <div class="p-3 border-bottom d-flex align-items-center justify-content-between gap-3">
              <div class="d-flex align-items-center gap-3">
                <?php if (!empty($cat['image'])): ?>
                  <img src="<?php echo htmlspecialchars(url($cat['image'])); ?>" alt="Category Image" class="rounded object-fit-cover shadow-sm flex-shrink-0" style="width: 50px; height: 50px;">
                <?php else: ?>
                  <div class="bg-light rounded d-flex align-items-center justify-content-center text-muted flex-shrink-0" style="width: 50px; height: 50px;">
                    <i class="bi bi-image opacity-50 fs-5"></i>
                  </div>
                <?php endif; ?>
                <div>
                  <h6 class="fw-bold text-dark mb-1"><?php echo htmlspecialchars($cat['title']); ?></h6>
                  <div class="d-inline-flex align-items-center gap-1">
                    <?php if ($index > 0): ?>
                      <form action="<?php echo url('/admin/categories/reorder'); ?>" method="POST" class="m-0 d-inline">
                        <input type="hidden" name="id" value="<?php echo $cat['id']; ?>">
                        <input type="hidden" name="direction" value="up">
                        <button type="submit" class="btn btn-outline-secondary btn-sm px-1 py-0" title="Move Up">
                          <i class="bi bi-arrow-up-short"></i>
                        </button>
                      </form>
                    <?php endif; ?>

                    <span class="badge bg-light text-dark border px-2 py-1 small">Order #<?php echo $cat['display_order']; ?></span>

                    <?php if ($index < $totalCategories - 1): ?>
                      <form action="<?php echo url('/admin/categories/reorder'); ?>" method="POST" class="m-0 d-inline">
                        <input type="hidden" name="id" value="<?php echo $cat['id']; ?>">
                        <input type="hidden" name="direction" value="down">
                        <button type="submit" class="btn btn-outline-secondary btn-sm px-1 py-0" title="Move Down">
                          <i class="bi bi-arrow-down-short"></i>
                        </button>
                      </form>
                    <?php endif; ?>
                  </div>
                </div>
              </div>

              <div class="d-flex align-items-center gap-2">
                <a href="<?php echo url('/admin/categories/form?id=' . $cat['id']); ?>" class="btn btn-outline-primary btn-sm">
                  <i class="bi bi-pencil"></i>
                </a>
                <form action="<?php echo url('/admin/categories/delete'); ?>" method="POST" onsubmit="return confirm('Are you sure you want to delete this category? All menu items under this category will be deleted too!');" class="m-0">
                  <input type="hidden" name="id" value="<?php echo $cat['id']; ?>">
                  <button type="submit" class="btn btn-outline-danger btn-sm">
                    <i class="bi bi-trash"></i>
                  </button>
                </form>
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
                <th>Category Title</th>
                <th class="text-center" style="width: 140px;">Order</th>
                <th class="text-end pe-4" style="width: 180px;">Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php 
                $totalCategories = count($categories);
                foreach ($categories as $index => $cat): 
              ?>
                <tr>
                  <td class="ps-4">
                    <?php if (!empty($cat['image'])): ?>
                      <img src="<?php echo htmlspecialchars(url($cat['image'])); ?>" alt="Category Image" class="rounded object-fit-cover shadow-sm" style="width: 60px; height: 60px;">
                  <?php else: ?>
                    <div class="bg-light rounded d-flex align-items-center justify-content-center text-muted" style="width: 60px; height: 60px;">
                      <i class="bi bi-image opacity-50 fs-4"></i>
                    </div>
                  <?php endif; ?>
                </td>
                <td>
                  <strong class="text-dark"><?php echo htmlspecialchars($cat['title']); ?></strong>
                </td>
                <td class="text-center">
                  <div class="d-inline-flex align-items-center gap-1">
                    <?php if ($index > 0): ?>
                      <form action="<?php echo url('/admin/categories/reorder'); ?>" method="POST" class="m-0">
                        <input type="hidden" name="id" value="<?php echo $cat['id']; ?>">
                        <input type="hidden" name="direction" value="up">
                        <button type="submit" class="btn btn-outline-secondary btn-sm px-1 py-0" title="Move Up">
                          <i class="bi bi-arrow-up-short fs-6"></i>
                        </button>
                      </form>
                    <?php else: ?>
                      <button class="btn btn-outline-secondary btn-sm px-1 py-0 opacity-25" disabled>
                        <i class="bi bi-arrow-up-short fs-6"></i>
                      </button>
                    <?php endif; ?>

                    <span class="badge bg-light text-dark border px-2 py-1">#<?php echo $cat['display_order']; ?></span>

                    <?php if ($index < $totalCategories - 1): ?>
                      <form action="<?php echo url('/admin/categories/reorder'); ?>" method="POST" class="m-0">
                        <input type="hidden" name="id" value="<?php echo $cat['id']; ?>">
                        <input type="hidden" name="direction" value="down">
                        <button type="submit" class="btn btn-outline-secondary btn-sm px-1 py-0" title="Move Down">
                          <i class="bi bi-arrow-down-short fs-6"></i>
                        </button>
                      </form>
                    <?php else: ?>
                      <button class="btn btn-outline-secondary btn-sm px-1 py-0 opacity-25" disabled>
                        <i class="bi bi-arrow-down-short fs-6"></i>
                      </button>
                    <?php endif; ?>
                  </div>
                </td>
                <td class="text-end pe-4">
                  <div class="d-inline-flex gap-2">
                    <a href="<?php echo url('/admin/categories/form?id=' . $cat['id']); ?>" class="btn btn-outline-primary btn-sm">
                      <i class="bi bi-pencil"></i>
                    </a>
                    
                    <form action="<?php echo url('/admin/categories/delete'); ?>" method="POST" onsubmit="return confirm('Are you sure you want to delete this category? All menu items under this category will be deleted too!');" class="m-0">
                      <input type="hidden" name="id" value="<?php echo $cat['id']; ?>">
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
        <i class="bi bi-grid-3x3-gap text-muted opacity-50 mb-3 fs-2"></i>
        <h5 class="fw-bold text-secondary">No Categories Found</h5>
        <p class="text-muted small">Create your first category to start organizing your menu items.</p>
        <a href="<?php echo url('/admin/categories/form'); ?>" class="btn btn-primary btn-sm mt-2">
          <i class="bi bi-plus-circle me-1"></i> Add Category
        </a>
      </div>
    <?php endif; ?>
  </div>
</main>

<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>
