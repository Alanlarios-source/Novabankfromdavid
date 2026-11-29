<?php
$pageTitle = 'Mis tarjetas';
$activePage = 'tarjetas';
require_once __DIR__ . '/partials/head.php';
require_once __DIR__ . '/partials/navbar.php';
?>

<main class="nb-main">
  <div class="nb-topbar d-flex justify-content-between align-items-center">
    <h1 class="h3 fw-bold mb-0" style="letter-spacing: -0.02em;">Mis tarjetas</h1>
    <button class="btn rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background: #f4f4f5;">
      <i class="bi bi-plus-lg"></i>
    </button>
  </div>

  <div class="p-3 p-lg-4">
    <div class="row g-4 align-items-start">
      <!-- Columna izquierda: Plástico -->
      <div class="col-lg-6 d-flex flex-column align-items-center">
        <div class="w-100 mb-4" style="max-width: 440px;">
          <div class="nb-segmented">
            <button type="button" class="nb-segmented-btn active" data-card-type="virtual">Virtual</button>
            <button type="button" class="nb-segmented-btn" data-card-type="fisica">Física</button>
          </div>
        </div>

        <div id="virtualCardEl" class="nb-virtual-card mb-3">
          <div class="d-flex justify-content-between align-items-center mb-5">
            <span class="fw-bold fs-4" style="letter-spacing: -0.04em;">nb</span>
            <i class="bi bi-wifi fs-5 text-secondary"></i>
          </div>

          <div id="cardNumberText" class="fs-4 fw-bold mb-4" style="letter-spacing: 0.08em;">
            •••• •••• •••• 4821
          </div>

          <div class="d-flex justify-content-between align-items-end">
            <div>
              <div class="text-secondary" style="font-size: 0.65rem; letter-spacing: 0.05em;">TITULAR</div>
              <div class="fw-semibold small">MARIANA RÍOS</div>
            </div>
            <div class="d-flex gap-4">
              <div>
                <div class="text-secondary" style="font-size: 0.65rem;">VENCE</div>
                <div id="cardExpText" class="fw-semibold small">••/••</div>
              </div>
              <div>
                <div class="text-secondary" style="font-size: 0.65rem;">CVV</div>
                <div id="cardCvvText" class="fw-semibold small">•••</div>
              </div>
            </div>
          </div>
        </div>

        <!-- Indicadores -->
        <div class="d-flex align-items-center gap-1 mb-3">
          <span style="width: 18px; height: 4px; border-radius: 99px; background: #09090b;"></span>
          <span style="width: 5px; height: 5px; border-radius: 50%; background: #d4d4d8;"></span>
        </div>

        <button type="button" id="toggleCardDataBtn" class="btn btn-nb-white px-4 py-2 small">
          <i class="bi bi-eye me-1"></i> Mostrar datos
        </button>
      </div>

      <!-- Columna derecha: Controles -->
      <div class="col-lg-6">
        <div class="nb-surface-card">
          <div class="d-flex justify-content-between align-items-center pb-3 mb-3 border-bottom">
            <div class="d-flex align-items-center gap-3">
              <span class="rounded-3 bg-white d-inline-flex align-items-center justify-content-center" style="width: 42px; height: 42px;">
                <i class="bi bi-lock"></i>
              </span>
              <div>
                <div class="fw-bold small">Congelar tarjeta</div>
                <small class="text-muted" style="font-size: 0.76rem;">Bloquea pagos temporalmente</small>
              </div>
            </div>
            <div class="form-check form-switch nb-switch m-0">
              <input class="form-check-input" type="checkbox" id="freezeCardSwitch">
            </div>
          </div>

          <div class="d-flex justify-content-between align-items-center pb-3 mb-3 border-bottom">
            <div class="d-flex align-items-center gap-3">
              <span class="rounded-3 bg-white d-inline-flex align-items-center justify-content-center" style="width: 42px; height: 42px;">
                <i class="bi bi-bar-chart-line"></i>
              </span>
              <div>
                <div class="fw-bold small">Límite diario</div>
                <small class="text-muted" style="font-size: 0.76rem;">$8,000.00 MXN</small>
              </div>
            </div>
            <div class="form-check form-switch nb-switch m-0">
              <input class="form-check-input" type="checkbox" checked>
            </div>
          </div>

          <div class="d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-3">
              <span class="rounded-3 bg-white d-inline-flex align-items-center justify-content-center" style="width: 42px; height: 42px;">
                <i class="bi bi-gear"></i>
              </span>
              <div>
                <div class="fw-bold small">Configurar tarjeta</div>
                <small class="text-muted" style="font-size: 0.76rem;">PIN, límites y compras en línea</small>
              </div>
            </div>
            <i class="bi bi-chevron-right text-muted"></i>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>

<?php require_once __DIR__ . '/partials/scripts.php'; ?>