<?php
$pageTitle = 'Transferir';
$activePage = 'dashboard';
require_once __DIR__ . '/partials/head.php';
require_once __DIR__ . '/partials/navbar.php';
?>

<main class="nb-main">
  <div class="nb-topbar d-flex align-items-center gap-3">
    <a href="dashboard.php" class="btn rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 38px; height: 38px; background: #f4f4f5;">
      <i class="bi bi-chevron-left"></i>
    </a>
    <div>
      <h1 class="h4 fw-bold mb-0">Transferir dinero</h1>
      <small class="text-muted">Envíos SPEI sin comisión 24/7</small>
    </div>
  </div>

  <div class="p-3 p-lg-4" style="max-width: 620px;">
    <div id="transferToast" class="alert d-none rounded-4 border-0 mb-3" style="background: #ecfccb; color: #09090b;"></div>

    <div class="nb-surface-card">
      <form id="transferForm">
        <div class="mb-3">
          <label class="form-label small fw-bold">Destinatario</label>
          <input type="text" id="destName" class="form-control nb-input" placeholder="Sofía Martínez" required>
        </div>
        <div class="mb-3">
          <label class="form-label small fw-bold">CLABE o tarjeta (18 dígitos)</label>
          <input type="text" class="form-control nb-input" maxlength="18" placeholder="646180157029834821" required>
        </div>
        <div class="row g-3 mb-4">
          <div class="col-sm-6">
            <label class="form-label small fw-bold">Monto (MXN)</label>
            <input type="number" id="destAmount" class="form-control nb-input" min="1" step="0.01" placeholder="$0.00" required>
          </div>
          <div class="col-sm-6">
            <label class="form-label small fw-bold">Concepto</label>
            <input type="text" class="form-control nb-input" placeholder="Transferencia" required>
          </div>
        </div>
        <button type="submit" class="btn btn-nb-black w-100 py-3">Enviar transferencia</button>
      </form>
    </div>
  </div>
</main>

<?php require_once __DIR__ . '/partials/scripts.php'; ?>