<?php
$pageTitle = htmlspecialchars($business['name'] ?? 'Restaurant Menu');
$isPublicMenu = true;
require_once __DIR__ . '/../layouts/header.php';
?>

<?php if (empty($categories)): ?>
  <div class="container my-5 py-5 text-center">
    <i class="bi bi-journal-x text-muted opacity-50 mb-3 fs-1"></i>
    <h3 class="fw-bold">No Menu Items Yet</h3>
    <p class="text-muted">We are setting up our delicious menu. Please check back later!</p>
  </div>
<?php else: ?>

  <style>
    .category-card-pill {
      cursor: pointer;
    }
    .category-card-pill img {
      transition: transform 0.35s ease;
    }
    .category-card-pill:hover img {
      transform: scale(1.12);
    }
    #items-grid .item-card {
      animation: fadeInUp 0.3s ease both;
    }
    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(10px); }
      to   { opacity: 1; transform: translateY(0); }
    }
  </style>

  <div class="sticky-top bg-white border-bottom shadow-sm">
    <div class="container">
      <div class="d-flex overflow-auto py-3 gap-3 text-nowrap" id="categories-scroll">
        <?php foreach ($categories as $index => $cat): ?>
          <button
            type="button" 
            class="category-card-pill btn p-0 rounded-4 overflow-hidden position-relative flex-shrink-0 border border-3 <?php echo $index === 0 ? 'border-danger shadow-sm active' : 'border-light-subtle'; ?>"
            data-category-id="<?php echo $cat['id']; ?>"
            onclick="switchCategory(<?php echo $cat['id']; ?>, this)"
            style="width: 150px; height: 80px;"
          >
            <?php if (!empty($cat['image'])): ?>
              <img src="<?php echo htmlspecialchars(url($cat['image'])); ?>" alt="<?php echo htmlspecialchars($cat['title']); ?>" class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover">
            <?php else: ?>
              <div class="position-absolute top-0 start-0 w-100 h-100 bg-secondary d-flex align-items-center justify-content-center">
                <i class="bi bi-grid-3x3-gap text-white opacity-50 fs-3"></i>
              </div>
            <?php endif; ?>

            <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark bg-opacity-50"></div>

            <span class="text-white fw-bold position-absolute bottom-0 end-0 p-2 text-end text-truncate small">
              <?php echo htmlspecialchars($cat['title']); ?>
            </span>
          </button>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <div class="container pb-5 mt-4" style="min-height: 400px; max-width: 900px;">
    <div class="d-flex flex-column gap-3" id="items-grid">
      <?php if (!empty($initialItems)): ?>
        <?php foreach ($initialItems as $item): ?>
          <div class="card border-0 shadow-sm rounded-4 overflow-hidden item-card">
            <div class="card-body p-3 p-md-4">
              <div class="row align-items-center g-3">
                <div class="col-auto">
                  <div class="position-relative rounded-3 overflow-hidden bg-light border" style="width: 85px; height: 85px;">
                    <?php if (!empty($item['image'])): ?>
                      <img src="<?php echo htmlspecialchars(url($item['image'])); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" class="w-100 h-100" style="object-fit: cover;">
                    <?php else: ?>
                      <div class="w-100 h-100 d-flex align-items-center justify-content-center text-muted">
                        <i class="bi bi-egg-fried opacity-40 fs-3"></i>
                      </div>
                    <?php endif; ?>
                  </div>
                </div>

                <div class="col">
                  <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                    <h4 class="h5 fw-bold mb-0 text-dark"><?php echo htmlspecialchars($item['name']); ?></h4>
                    <?php if (!$item['available']): ?>
                      <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-2 py-1 small">Sold Out</span>
                    <?php else: ?>
                      <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2 py-1 small">Available</span>
                    <?php endif; ?>
                  </div>
                  <p class="text-secondary small mb-0 pe-md-3" style="line-height: 1.45;">
                    <?php echo htmlspecialchars($item['description']); ?>
                  </p>
                </div>

                <div class="col-auto text-end ps-0">
                  <div class="fs-4 fw-bolder text-danger">
                    $<?php echo number_format($item['price'], 2); ?>
                  </div>
                </div>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="text-center py-5 text-muted bg-white rounded-4 border shadow-sm">
          <i class="bi bi-slash-circle fs-2 d-block mb-2 text-danger opacity-50"></i>
          No items found under this category.
        </div>
      <?php endif; ?>
    </div>
  </div>

<?php endif; ?>

<div class="modal fade" id="qrCodeModal" tabindex="-1" aria-labelledby="qrCodeModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-sm">
    <div class="modal-content rounded-4 border-0 shadow">
      <div class="modal-header border-0 pb-0">
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center pt-0">
        <h5 class="fw-bold mb-3" id="qrCodeModalLabel">Menu QR Code</h5>
        <p class="small text-muted mb-4">Scan to view our digital menu on your phone.</p>
        
        <div class="bg-white p-3 d-inline-block rounded-3 border mb-4">
          <canvas id="qr-canvas" style="width: 180px; height: 180px;"></canvas>
        </div>
        
        <div>
          <a id="download-qr" href="#" download="menu-qrcode.png" class="btn btn-danger w-100 rounded-pill py-2 fw-semibold">
            <i class="bi bi-download me-1"></i> Download Image
          </a>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/qrcode/build/qrcode.min.js"></script>
<script>
  const API_BASE = <?php echo json_encode(rtrim($_ENV['APP_URL'] ?? '', '/')); ?>;

  function renderItems(items) {
    const grid = document.getElementById('items-grid');

    if (!items || items.length === 0) {
      grid.innerHTML = `
        <div class="text-center py-5 text-muted bg-white rounded-4 border shadow-sm">
          <i class="bi bi-slash-circle fs-2 d-block mb-2 text-danger opacity-50"></i>
          No items found under this category.
        </div>`;
      return;
    }

    grid.innerHTML = items.map(item => {
      const imageHtml = item.image
        ? `<img src="${API_BASE + item.image}" alt="${escHtml(item.name)}" class="w-100 h-100" style="object-fit: cover;">`
        : `<div class="w-100 h-100 d-flex align-items-center justify-content-center text-muted"><i class="bi bi-egg-fried opacity-40 fs-3"></i></div>`;

      const badge = parseInt(item.available)
        ? `<span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2 py-1 small">Available</span>`
        : `<span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-2 py-1 small">Sold Out</span>`;

      const price = parseFloat(item.price).toFixed(2);

      return `
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden item-card">
          <div class="card-body p-3 p-md-4">
            <div class="row align-items-center g-3">
              <div class="col-auto">
                <div class="position-relative rounded-3 overflow-hidden bg-light border" style="width: 85px; height: 85px;">
                  ${imageHtml}
                </div>
              </div>
              <div class="col">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                  <h4 class="h5 fw-bold mb-0 text-dark">${escHtml(item.name)}</h4>
                  ${badge}
                </div>
                <p class="text-secondary small mb-0 pe-md-3" style="line-height: 1.45;">${escHtml(item.description ?? '')}</p>
              </div>
              <div class="col-auto text-end ps-0">
                <div class="fs-4 fw-bolder text-danger">$${price}</div>
              </div>
            </div>
          </div>
        </div>`;
    }).join('');
  }

  function escHtml(str) {
    return String(str)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#039;');
  }

  function showLoadingState() {
    document.getElementById('items-grid').innerHTML = `
      <div class="text-center py-5 text-muted">
        <div class="spinner-border text-danger opacity-50" role="status" style="width: 2rem; height: 2rem;"></div>
        <p class="small mt-3 mb-0">Loading items...</p>
      </div>`;
  }

  function switchCategory(categoryId, element) {
    // Update active pill styling
    document.querySelectorAll('.category-card-pill').forEach(btn => {
      btn.classList.remove('border-danger', 'shadow-sm', 'active');
      btn.classList.add('border-light-subtle');
    });
    element.classList.remove('border-light-subtle');
    element.classList.add('border-danger', 'shadow-sm', 'active');

    // Scroll pill into center view
    const container = document.getElementById('categories-scroll');
    container.scrollLeft = (element.offsetLeft - container.clientWidth / 2) + element.clientWidth / 2;

    showLoadingState();

    // Fetch items for the selected category
    fetch(`${API_BASE}/menu/items?category_id=${categoryId}`)
      .then(res => {
        if (!res.ok) throw new Error('Network error');
        return res.json();
      })
      .then(items => renderItems(items))
      .catch(() => {
        document.getElementById('items-grid').innerHTML = `
          <div class="text-center py-5 text-muted bg-white rounded-4 border shadow-sm">
            <i class="bi bi-exclamation-circle fs-2 d-block mb-2 text-danger opacity-50"></i>
            Failed to load items. Please try again.
          </div>`;
      });
  }

  document.addEventListener('DOMContentLoaded', () => {
    const menuUrl = <?php echo json_encode($menuUrl ?? ''); ?>;
    const canvas = document.getElementById('qr-canvas');
    const downloadBtn = document.getElementById('download-qr');

    if (canvas && menuUrl) {
      QRCode.toCanvas(canvas, menuUrl, {
        width: 250,
        margin: 1,
        color: { dark: '#111116', light: '#ffffff' }
      }, function (error) {
        if (error) {
          console.error(error);
        } else {
          downloadBtn.href = canvas.toDataURL('image/png');
        }
      });
    }
  });
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
