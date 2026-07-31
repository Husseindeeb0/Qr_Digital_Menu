<?php if (isset($isPublicMenu) && $isPublicMenu): ?>
  <?php
  $businessName = !empty($business['name']) ? htmlspecialchars($business['name']) : 'Restaurant Name';
  $businessDescription = !empty($business['description']) ? htmlspecialchars($business['description']) : 'Welcome to our digital menu. Enjoy our handpicked selection of delicious meals.';
  $businessPhone = !empty($business['phone']) ? htmlspecialchars($business['phone']) : '+1 (555) 123-4567';
  $businessAddress = !empty($business['address']) ? htmlspecialchars($business['address']) : '123 Culinary Road, Gourmet Suite 101';
  $logo = !empty($business['logo']) ? htmlspecialchars($business['logo']) : '';
  ?>
  <footer class="text-light py-4 mt-5 border-top border-secondary border-opacity-25" style="background-color: #111116;">
    <div class="container">
      <div class="row g-4 align-items-start">
        <div class="col-12 col-md-7">
          <?php if (!empty($logo)): ?>
            <div class="mb-2">
              <img alt="<?php echo $businessName; ?> Logo" src="<?php echo url($logo); ?>" class="rounded-3 border border-secondary border-opacity-25 p-1 bg-dark" style="max-height: 55px; max-width: 180px; object-fit: contain;" />
            </div>
          <?php else: ?>
            <h5 class="fw-bold text-white mb-2"><?php echo $businessName; ?></h5>
          <?php endif; ?>
          <p class="small text-secondary pe-md-4 mb-0" style="line-height: 1.6;">
            <?php echo $businessDescription; ?>
          </p>
        </div>

        <div class="col-12 col-md-5">
          <h5 class="fw-bold text-white mb-3">Contact & Location</h5>
          <div class="d-flex align-items-center gap-2 mb-2 small text-secondary">
            <i class="bi bi-telephone text-danger fs-6"></i>
            <span><?php echo $businessPhone; ?></span>
          </div>
          <div class="d-flex align-items-start gap-2 small text-secondary">
            <i class="bi bi-geo-alt text-danger fs-6 mt-1"></i>
            <span><?php echo $businessAddress; ?></span>
          </div>
        </div>
      </div>

      <hr class="opacity-10 my-4 border-secondary">
      <div class="d-flex justify-content-between flex-wrap gap-2 text-center small text-secondary opacity-50">
        <span>&copy; <?php echo date('Y'); ?> <?php echo $businessName; ?>. All rights reserved.</span>
        <span>Powered by QR Digital Menu</span>
      </div>
    </div>
  </footer>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>