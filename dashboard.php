<?php
$pageTitle = 'Inicio';
$activePage = 'dashboard';
require_once __DIR__ . '/partials/head.php';
require_once __DIR__ . '/partials/navbar.php';
?>

<main class="nb-main">
  <div class="nb-topbar">
    <h1 class="h3 fw-bold mb-0" style="letter-spacing: -0.02em;">Hola, Mariana</h1>
    <small class="text-muted">Aquí tienes el resumen de tus finanzas.</small>
  </div>

  <div class="p-3 p-lg-4" style="max-width: 820px;">
    <!-- Tarjeta negra de saldo -->
    <div class="nb-hero-balance mb-4">
      <div class="d-flex align-items-center gap-2 text-secondary small mb-3">
        <span>Saldo disponible</span>
        <button id="toggleBalanceBtn" class="btn btn-sm p-0 border-0 text-secondary bg-transparent">
          <i class="bi bi-eye"></i>
        </button>
      </div>

      <div id="balanceDisplay" class="fw-bold mb-4" style="font-size: clamp(2.2rem, 5vw, 3.25rem); letter-spacing: -0.03em; line-height: 1;">
        $48,320<span class="text-secondary">.75</span>
      </div>

      <div class="d-flex justify-content-between align-items-center pt-2">
        <span class="text-secondary small">Cuenta principal ·· 4821</span>
        <span class="nb-lime-pill-badge">nb</span>
      </div>
    </div>

    <!-- 4 Acciones Rápidas -->
    <div class="nb-outline-card mb-4">
      <div class="row text-center g-3">
        <div class="col-3">
          <a href="transferencias.php" class="text-decoration-none text-dark d-block">
            <span class="nb-action-circle mb-2"><i class="bi bi-send"></i></span>
            <div class="fw-semibold" style="font-size: 0.8rem;">Transferir</div>
          </a>
        </div>
        <div class="col-3">
          <a href="transferencias.php" class="text-decoration-none text-dark d-block">
            <span class="nb-action-circle mb-2"><i class="bi bi-download"></i></span>
            <div class="fw-semibold" style="font-size: 0.8rem;">Ingresar</div>
          </a>
        </div>
        <div class="col-3">
          <a href="transferencias.php" class="text-decoration-none text-dark d-block">
            <span class="nb-action-circle mb-2"><i class="bi bi-wallet2"></i></span>
            <div class="fw-semibold" style="font-size: 0.8rem;">Pagar servicios</div>
          </a>
        </div>
        <div class="col-3">
          <a href="metas.php" class="text-decoration-none text-dark d-block">
            <span class="nb-action-circle mb-2"><i class="bi bi-three-dots"></i></span>
            <div class="fw-semibold" style="font-size: 0.8rem;">Más</div>
          </a>
        </div>
      </div>
    </div>

    <!-- Banner verde lima -->
    <a href="actividad.php" class="nb-insight-banner d-flex align-items-center justify-content-between">
      <div class="d-flex align-items-center gap-3">
        <span class="nb-help-icon"><i class="bi bi-bar-chart-line"></i></span>
        <div>
          <div class="text-muted" style="font-size: 0.78rem;">Este mes has gastado</div>
          <div style="font-size: 0.92rem;"><strong>12% menos</strong> que el mes anterior</div>
        </div>
      </div>
      <i class="bi bi-chevron-right text-muted"></i>
    </a>
  </div>
</main>

<?php require_once __DIR__ . '/partials/scripts.php'; ?>