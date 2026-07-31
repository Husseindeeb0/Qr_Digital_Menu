<?php
require_once __DIR__ . '/../../app/helpers/Session.php';
Session::start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo $pageTitle ?? 'QR Digital Menu - Admin Panel'; ?></title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Google Fonts and Icons -->
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body style="font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8f9fa;">

<?php
if (Session::isAuthenticated()) {
  require_once __DIR__ . '/navbar.php';
}
?>

<?php if (isset($isPublicMenu) && $isPublicMenu): ?>
  <?php
  $businessName = !empty($business['name']) ? htmlspecialchars($business['name']) : 'Restaurant Name';
  $businessLogo = !empty($business['logo']) ? htmlspecialchars(url($business['logo'])) : null;
  $businessDescription = !empty($business['description']) ? htmlspecialchars($business['description']) : 'Welcome to our digital menu. Enjoy our handpicked selection of delicious meals.';
  ?>
  <header class="bg-dark text-white py-3 border-bottom border-danger border-3 position-relative" style="background: linear-gradient(135deg, #1f1f2e 0%, #111116 100%);">
    <div class="container">
      <div class="d-flex flex-column flex-md-row align-items-center justify-content-between gap-3">
        <div class="d-flex align-items-center gap-3 text-center text-md-start">
          <?php if ($businessLogo): ?>
            <img src="<?php echo $businessLogo; ?>" alt="<?php echo $businessName; ?> Logo" class="rounded-circle border border-2 border-danger shadow-sm flex-shrink-0" style="width: 60px; height: 60px; object-fit: cover;">
          <?php else: ?>
            <div class="rounded-circle border border-2 border-danger shadow-sm flex-shrink-0 d-flex align-items-center justify-content-center bg-secondary fw-bold text-white fs-4" style="width: 60px; height: 60px;">
              <?php echo strtoupper(substr($businessName, 0, 1)); ?>
            </div>
          <?php endif; ?>

          <div>
            <h2 class="h4 fw-bold mb-1" style="font-family: 'Plus Jakarta Sans', sans-serif; letter-spacing: -0.3px;"><?php echo $businessName; ?></h2>
            <p class="small text-light opacity-75 mb-0" style="max-width: 550px;">
              <?php echo $businessDescription; ?>
            </p>
          </div>
        </div>

        <div class="d-flex align-items-center gap-2 flex-shrink-0">
          <button type="button" class="btn btn-outline-danger btn-sm text-white rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#qrCodeModal">
            <i class="bi bi-qr-code me-1"></i> View Menu QR Code
          </button>
          <?php if (Session::isAuthenticated()): ?>
            <a href="<?php echo url('/dashboard'); ?>" class="btn btn-outline-light btn-sm rounded-pill px-3">
              <i class="bi bi-speedometer2 me-1"></i> Admin Panel
            </a>
          <?php else: ?>
            <a href="<?php echo url('/login'); ?>" class="btn btn-outline-light btn-sm rounded-pill px-3">
              <i class="bi bi-shield-lock me-1"></i> Admin Login
            </a>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </header>
<?php endif; ?>

<?php if ($error = Session::getFlash('error')): ?>
  <div class="container mt-3">
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
      <i class="bi bi-exclamation-triangle-fill me-2"></i>
      <?php echo htmlspecialchars($error); ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  </div>
<?php endif; ?>

<?php if ($success = Session::getFlash('success')): ?>
  <div class="container mt-3">
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      <i class="bi bi-check-circle-fill me-2"></i>
      <?php echo htmlspecialchars($success); ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  </div>
<?php endif; ?>
