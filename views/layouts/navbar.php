<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="<?php echo url('/dashboard'); ?>">
      <i class="bi bi-qr-code-scan me-2 text-primary fs-4"></i>
      <strong>QR Digital Menu</strong>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar" aria-controls="adminNavbar" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="adminNavbar">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link" href="<?php echo url('/dashboard'); ?>">
            <i class="bi bi-speedometer2 me-1"></i> Dashboard
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="<?php echo url('/'); ?>">
            <i class="bi bi-eye me-1"></i> View Menu
          </a>
        </li>
      </ul>
      <div class="d-flex align-items-center">
        <span class="text-light me-3 small">
          <i class="bi bi-person-circle me-1"></i>
          <?php echo htmlspecialchars($_SESSION['admin_name'] ?? 'Admin'); ?>
        </span>
        <form action="<?php echo url('/logout'); ?>" method="POST" class="m-0">
          <button type="submit" class="btn btn-outline-danger btn-sm">
            <i class="bi bi-box-arrow-right me-1"></i> Logout
          </button>
        </form>
      </div>
    </div>
  </div>
</nav>