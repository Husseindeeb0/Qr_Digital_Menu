<?php require_once __DIR__ . '/../../layouts/header.php'; ?>

<main class="container py-4">
  <div class="row justify-content-center">
    <div class="col-md-8 col-lg-7">

      <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small">
          <li class="breadcrumb-item"><a href="<?php echo url('/dashboard'); ?>" class="text-decoration-none">Dashboard</a></li>
          <li class="breadcrumb-item"><a href="<?php echo url('/admin/business'); ?>" class="text-decoration-none">Business Settings</a></li>
          <li class="breadcrumb-item active" aria-current="page">Edit</li>
        </ol>
      </nav>

      <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold m-0">
          <i class="bi bi-pencil-square me-2 text-primary"></i>
          <?php echo !empty($business) ? 'Edit Business Settings' : 'Setup Business'; ?>
        </h2>
        <a href="<?php echo url('/admin/business'); ?>" class="btn btn-outline-secondary btn-sm">
          <i class="bi bi-arrow-left me-1"></i> Back
        </a>
      </div>

      <div class="card shadow-sm">
        <div class="card-body p-4">
          <form action="<?php echo url('/admin/business/save'); ?>" method="POST" enctype="multipart/form-data" novalidate>

            <!-- Business Name -->
            <div class="mb-4">
              <label for="name" class="form-label fw-semibold">
                Business Name <span class="text-danger">*</span>
              </label>
              <input
                type="text"
                id="name"
                name="name"
                class="form-control"
                placeholder="e.g. Gourmet Burger Bistro"
                value="<?php echo htmlspecialchars($business['name'] ?? ''); ?>"
                required
              >
              <div class="invalid-feedback">Please enter your business name.</div>
              <div class="form-text">This name will appear on the public menu.</div>
            </div>

            <!-- Description -->
            <div class="mb-4">
              <label for="description" class="form-label fw-semibold">Description</label>
              <textarea
                id="description"
                name="description"
                class="form-control"
                rows="3"
                placeholder="A brief overview about your business..."
              ><?php echo htmlspecialchars($business['description'] ?? ''); ?></textarea>
            </div>

            <!-- Phone & Address in 2 columns -->
            <div class="row g-3 mb-4">
              <div class="col-md-6">
                <label for="phone" class="form-label fw-semibold">Phone Number</label>
                <div class="input-group">
                  <span class="input-group-text bg-light text-muted"><i class="bi bi-telephone"></i></span>
                  <input
                    type="text"
                    id="phone"
                    name="phone"
                    class="form-control"
                    placeholder="+1 (555) 000-0000"
                    value="<?php echo htmlspecialchars($business['phone'] ?? ''); ?>"
                  >
                </div>
              </div>

              <div class="col-md-6">
                <label for="address" class="form-label fw-semibold">Address</label>
                <div class="input-group">
                  <span class="input-group-text bg-light text-muted"><i class="bi bi-geo-alt"></i></span>
                  <input
                    type="text"
                    id="address"
                    name="address"
                    class="form-control"
                    placeholder="123 Main Street, Suite 100"
                    value="<?php echo htmlspecialchars($business['address'] ?? ''); ?>"
                  >
                </div>
              </div>
            </div>

            <div class="mb-4">
              <label for="logo" class="form-label fw-semibold">Business Logo</label>

              <?php if (!empty($business['logo'])): ?>
                <div class="mb-2 d-flex align-items-center gap-3">
                  <img
                    id="current-logo"
                    src="<?php echo htmlspecialchars(url($business['logo'])); ?>"
                    alt="Current Logo"
                    class="img-thumbnail rounded shadow-sm"
                    style="height: 80px; width: 80px; object-fit: cover;"
                  >
                  <div>
                    <p class="mb-0 small text-muted">Current logo</p>
                    <p class="mb-0 small text-secondary">Upload a new image to replace it.</p>
                  </div>
                </div>
              <?php endif; ?>

              <input
                type="file"
                id="logo"
                name="logo"
                class="form-control"
                accept="image/jpeg,image/png,image/gif,image/webp"
              >
              <div class="form-text">Accepted formats: JPEG, PNG, GIF, WebP. Max size: 2MB.</div>

              <div id="logo-preview-wrapper" class="mt-3 d-none">
                <p class="small text-muted mb-1">New image preview:</p>
                <img
                  id="logo-preview"
                  src=""
                  alt="Logo Preview"
                  class="img-thumbnail rounded shadow-sm"
                  style="height: 80px; width: 80px; object-fit: cover;"
                />
              </div>
            </div>

            <hr class="opacity-10 my-4">

            <div class="d-flex justify-content-end gap-2">
              <a href="<?php echo url('/admin/business'); ?>" class="btn btn-outline-secondary">
                <i class="bi bi-x-circle me-1"></i> Cancel
              </a>
              <button type="submit" class="btn btn-primary px-4">
                <i class="bi bi-floppy me-1"></i> Save Changes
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

    const logoInput = document.getElementById('logo');
    const logoPreview = document.getElementById('logo-preview');
    const logoPreviewWrapper = document.getElementById('logo-preview-wrapper');

    if (logoInput) {
      logoInput.addEventListener('change', function () {
        const file = this.files[0];
        if (file) {
          const reader = new FileReader();
          reader.onload = function (e) {
            logoPreview.src = e.target.result;
            logoPreviewWrapper.classList.remove('d-none');
          }
          reader.readAsDataURL(file);
        } else {
          logoPreview.src = '';
          logoPreviewWrapper.classList.add('d-none');
        }
      });
    }
  </script>
</main>

<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>
