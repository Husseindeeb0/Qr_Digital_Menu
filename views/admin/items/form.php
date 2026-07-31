<?php require_once __DIR__ . '/../../layouts/header.php'; ?>

<main class="container py-4">
  <div class="row justify-content-center">
    <div class="col-md-8 col-lg-7">

      <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small">
          <li class="breadcrumb-item"><a href="<?php echo url('/dashboard'); ?>" class="text-decoration-none">Dashboard</a></li>
          <li class="breadcrumb-item"><a href="<?php echo url('/admin/items'); ?>" class="text-decoration-none">Items</a></li>
          <li class="breadcrumb-item active" aria-current="page"><?php echo !empty($item) ? 'Edit' : 'Add'; ?></li>
        </ol>
      </nav>

      <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold m-0">
          <i class="bi bi-pencil-square me-2 text-primary"></i>
          <?php echo !empty($item) ? 'Edit Menu Item' : 'Add Menu Item'; ?>
        </h2>
        <a href="<?php echo url('/admin/items'); ?>" class="btn btn-outline-secondary btn-sm">
          <i class="bi bi-arrow-left me-1"></i> Back
        </a>
      </div>

      <div class="card shadow-sm">
        <div class="card-body p-4">
          <!-- Form action changes depending on edit vs create -->
          <form action="<?php echo !empty($item) ? url('/admin/items/update') : url('/admin/items/create'); ?>" method="POST" enctype="multipart/form-data" novalidate>
            
            <?php if (!empty($item)): ?>
              <input type="hidden" name="id" value="<?php echo $item['id']; ?>">
            <?php endif; ?>

            <!-- Category Selection -->
            <div class="mb-4">
              <label for="category_id" class="form-label fw-semibold">
                Category <span class="text-danger">*</span>
              </label>
              <select id="category_id" name="category_id" class="form-select" required>
                <option value="">-- Select a Category --</option>
                <?php foreach ($categories as $cat): ?>
                  <option value="<?php echo $cat['id']; ?>" <?php echo (isset($item['category_id']) && $item['category_id'] == $cat['id']) ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($cat['title']); ?>
                  </option>
                <?php endforeach; ?>
              </select>
              <div class="invalid-feedback">Please select a category.</div>
            </div>

            <!-- Item Name -->
            <div class="mb-4">
              <label for="name" class="form-label fw-semibold">
                Item Name <span class="text-danger">*</span>
              </label>
              <input
                type="text"
                id="name"
                name="name"
                class="form-control"
                placeholder="e.g. Classic Cheeseburger, Iced Latte"
                value="<?php echo htmlspecialchars($item['name'] ?? ''); ?>"
                required
              >
              <div class="invalid-feedback">Please enter an item name.</div>
            </div>

            <!-- Description -->
            <div class="mb-4">
              <label for="description" class="form-label fw-semibold">
                Description <span class="text-danger">*</span>
              </label>
              <textarea
                id="description"
                name="description"
                class="form-control"
                rows="3"
                placeholder="Ingredients, preparation details, or flavor profile..."
                required
              ><?php echo htmlspecialchars($item['description'] ?? ''); ?></textarea>
              <div class="invalid-feedback">Please enter a description.</div>
            </div>

            <!-- Price & Availability -->
            <div class="row g-4 mb-4 align-items-center">
              <div class="col-md-6">
                <label for="price" class="form-label fw-semibold">
                  Price ($) <span class="text-danger">*</span>
                </label>
                <div class="input-group has-validation">
                  <span class="input-group-text">$</span>
                  <input
                    type="number"
                    step="0.01"
                    min="0.01"
                    id="price"
                    name="price"
                    class="form-control"
                    placeholder="9.99"
                    value="<?php echo htmlspecialchars($item['price'] ?? ''); ?>"
                    required
                  >
                  <div class="invalid-feedback">Please enter a valid price (greater than 0).</div>
                </div>
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold d-block">Availability Status</label>
                <div class="form-check form-switch mt-2">
                  <input
                    class="form-check-input"
                    type="checkbox"
                    role="switch"
                    id="available"
                    name="available"
                    value="1"
                    <?php echo (!isset($item) || !empty($item['available'])) ? 'checked' : ''; ?>
                  >
                  <label class="form-check-label" for="available">Available for Order</label>
                </div>
              </div>
            </div>

            <!-- Image Upload -->
            <div class="mb-4">
              <label for="image" class="form-label fw-semibold">Item Image <?php echo empty($item) ? '<span class="text-danger">*</span>' : ''; ?></label>

              <?php if (!empty($item['image'])): ?>
                <div class="mb-2 d-flex align-items-center gap-3">
                  <img
                    id="current-image"
                    src="<?php echo htmlspecialchars(url($item['image'])); ?>"
                    alt="Current Image"
                    class="img-thumbnail rounded shadow-sm"
                    style="height: 80px; width: 80px; object-fit: cover;"
                  >
                  <div>
                    <p class="mb-0 small text-muted">Current item image</p>
                    <p class="mb-0 small text-secondary">Upload a new file to replace it.</p>
                  </div>
                </div>
              <?php endif; ?>

              <input
                type="file"
                id="image"
                name="image"
                class="form-control"
                accept="image/jpeg,image/png,image/webp"
                <?php echo empty($item) ? 'required' : ''; ?>
              >
              <div class="invalid-feedback">Please select a valid image file.</div>
              <div class="form-text">Accepted formats: JPEG, PNG, WebP. Max size: 5MB.</div>

              <!-- FileReader preview -->
              <div id="image-preview-wrapper" class="mt-3 d-none">
                <p class="small text-muted mb-1">New image preview:</p>
                <img
                  id="image-preview"
                  src=""
                  alt="Image Preview"
                  class="img-thumbnail rounded shadow-sm"
                  style="height: 80px; width: 80px; object-fit: cover;"
                >
              </div>
            </div>

            <hr class="opacity-10 my-4">

            <div class="d-flex justify-content-end gap-2">
              <a href="<?php echo url('/admin/items'); ?>" class="btn btn-outline-secondary">
                <i class="bi bi-x-circle me-1"></i> Cancel
              </a>
              <button type="submit" class="btn btn-primary px-4">
                <i class="bi bi-floppy me-1"></i>
                <?php echo !empty($item) ? 'Save Changes' : 'Create Menu Item'; ?>
              </button>
            </div>

          </form>
        </div>
      </div>

    </div>
  </div>

  <script>
    // Bootstrap client-side form validation
    (function () {
      'use strict';
      const forms = document.querySelectorAll('form');
      Array.from(forms).forEach(function (form) {
        form.addEventListener('submit', function (event) {
          if (!form.checkValidity()) {
            event.preventDefault();
            event.stopPropagation();
          }
          form.classList.add('was-validated');
        }, false);
      });
    })();

    const imageInput = document.getElementById('image');
    const preview = document.getElementById('image-preview');
    const previewWrapper = document.getElementById('image-preview-wrapper');

    imageInput.addEventListener('change', function () {
      const file = this.files[0];
      if (file) {
        const reader = new FileReader();
        reader.onload = function (e) {
          preview.src = e.target.result;
          previewWrapper.classList.remove('d-none');
        }
        reader.readAsDataURL(file);
      } else {
        preview.src = '';
        previewWrapper.classList.add('d-none');
      }
    });
  </script>
</main>

<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>
