<?php require_once __DIR__ . '/../../layouts/header.php'; ?>

<div class="container">
  <div class="row justify-content-center min-vh-100 align-items-center">
    <div class="col-md-5 col-lg-4">
      <div class="card shadow-lg p-3">
        <div class="card-body">
          <div class="text-center mb-4">
            <div class="bg-primary text-white d-inline-flex p-3 rounded-circle mb-3 shadow">
              <i class="bi bi-shield-lock-fill fs-2"></i>
            </div>
            <h3 class="fw-bold">Welcome Back</h3>
            <p class="text-muted small">Please enter your admin credentials</p>
          </div>
          
          <form method="POST" action="<?php echo url('/login'); ?>" novalidate>
            <div class="mb-3">
              <label class="form-label small fw-semibold text-secondary">Email Address</label>
              <div class="input-group has-validation">
                <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-envelope"></i></span>
                <input
                  type="email"
                  name="email"
                  class="form-control bg-light border-start-0"
                  placeholder="admin@example.com"
                  required
                >
                <div class="invalid-feedback">Please enter a valid email address.</div>
              </div>
            </div>

            <div class="mb-4">
              <label class="form-label small fw-semibold text-secondary">Password</label>
              <div class="input-group has-validation">
                <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-key"></i></span>
                <input
                  type="password"
                  name="password"
                  class="form-control bg-light border-start-0"
                  placeholder="••••••••"
                  required
                >
                <div class="invalid-feedback">Please enter your password.</div>
              </div>
            </div>

            <button
              type="submit"
              class="btn btn-primary w-100 py-2 shadow-sm"
            >
              Sign In <i class="bi bi-box-arrow-in-right ms-1"></i>
            </button>
          </form>
        </div>
      </div>
      <div class="text-center mt-3">
        <a href="<?php echo url('/'); ?>" class="text-decoration-none small text-secondary">
          <i class="bi bi-arrow-left"></i> Back to Public Menu
        </a>
      </div>
    </div>
  </div>
</div>

<script>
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
</script>

<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>