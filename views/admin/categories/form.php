<?php require_once __DIR__ . '/../../layouts/header.php'; ?>

<main class="container py-4">
  <div class="row justify-content-center">
    <div class="col-md-8 col-lg-7">

      <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small">
          <li class="breadcrumb-item"><a href="<?php echo url('/dashboard'); ?>" class="text-decoration-none">Dashboard</a></li>
          <li class="breadcrumb-item"><a href="<?php echo url('/admin/categories'); ?>" class="text-decoration-none">Categories</a></li>
          <li class="breadcrumb-item active" aria-current="page"><?php echo !empty($category) ? 'Edit' : 'Add'; ?></li>
        </ol>
      </nav>

      <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold m-0">
          <i class="bi bi-pencil-square me-2 text-primary"></i>
          <?php echo !empty($category) ? 'Edit Category' : 'Add Category'; ?>
        </h2>
        <a href="<?php echo url('/admin/categories'); ?>" class="btn btn-outline-secondary btn-sm">
          <i class="bi bi-arrow-left me-1"></i> Back
        </a>
      </div>

      <div class="card shadow-sm">
        <div class="card-body p-4">
          <!-- Form action changes depending on edit vs create -->
          <form action="<?php echo !empty($category) ? url('/admin/categories/update') : url('/admin/categories/create'); ?>" method="POST" enctype="multipart/form-data" novalidate>
            
            <?php if (!empty($category)): ?>
              <input type="hidden" name="id" value="<?php echo $category['id']; ?>">
            <?php endif; ?>

            <!-- Title -->
            <div class="mb-4">
              <label for="title" class="form-label fw-semibold">
                Category Title <span class="text-danger">*</span>
              </label>
              <input
                type="text"
                id="title"
                name="title"
                class="form-control"
                placeholder="e.g. Appetizers, Desserts, Drinks"
                value="<?php echo htmlspecialchars($category['title'] ?? ''); ?>"
                required
              >
              <div class="invalid-feedback">Please enter a category title.</div>
            </div>


            <!-- Image Upload -->
            <div class="mb-4">
              <label for="image" class="form-label fw-semibold">Category Image <?php echo empty($category) ? '<span class="text-danger">*</span>' : ''; ?></label>

              <?php if (!empty($category['image'])): ?>
                <div class="mb-2 d-flex align-items-center gap-3">
                  <img
                    id="current-image"
                    src="<?php echo htmlspecialchars(url($category['image'])); ?>"
                    alt="Current Image"
                    class="img-thumbnail rounded shadow-sm"
                    style="height: 80px; width: 80px; object-fit: cover;"
                  >
                  <div>
                    <p class="mb-0 small text-muted">Current category image</p>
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
                <?php echo empty($category) ? 'required' : ''; ?>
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
              <a href="<?php echo url('/admin/categories'); ?>" class="btn btn-outline-secondary">
                <i class="bi bi-x-circle me-1"></i> Cancel
              </a>
              <button type="submit" class="btn btn-primary px-4">
                <i class="bi bi-floppy me-1"></i>
                <?php echo !empty($category) ? 'Save Changes' : 'Create Category'; ?>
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
