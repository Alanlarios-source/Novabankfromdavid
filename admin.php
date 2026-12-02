<?php
$pageTitle = 'Panel de administración';
require_once __DIR__ . '/partials/head.php';
?>

<header class="bg-white border-bottom px-3 px-lg-5 py-3 sticky-top">
  <div class="d-flex justify-content-between align-items-center">
    <div class="d-flex align-items-center gap-3">
      <a href="admin.php" class="nb-wordmark fs-4">novabank<span class="nb-dot">.</span></a>
      <span class="badge rounded-pill text-dark fw-bold px-2 py-1" style="background: #ecfccb; font-size: 0.68rem;">ADMIN</span>
      <div class="d-none d-md-block border-start ps-3">
        <div class="fw-bold small" style="line-height: 1.1;">Clientes</div>
        <small class="text-muted" style="font-size: 0.72rem;">Panel de administración</small>
      </div>
    </div>

    <a href="login.php" class="btn btn-nb-soft py-2 px-3 small">
      <i class="bi bi-chevron-left me-1"></i> Salir del panel
    </a>
  </div>
</header>

<main class="container-fluid px-3 px-lg-5 py-4" style="background-color: #f8f8f8; min-height: calc(100vh - 68px);">
  <div id="adminAlert" class="alert d-none rounded-4 border-0 mb-3 small" role="alert"></div>

  <div class="row g-4 align-items-stretch">
    
    <!-- Columna Izquierda: Listado y búsqueda de clientes -->
    <div class="col-lg-7">
      <div class="bg-white rounded-4 p-4 h-100 border">
        <div class="d-flex justify-content-between align-items-start mb-3">
          <div>
            <h2 class="h5 fw-bold mb-0">Listado de clientes</h2>
            <small id="clientCountLabel" class="text-muted" style="font-size: 0.76rem;">2 clientes registrados</small>
          </div>
          <span id="clientCountBadge" class="badge rounded-3 text-dark fw-bold px-2 py-1" style="background: #ecfccb;">2</span>
        </div>

        <!-- Buscador -->
        <div class="input-group mb-3 rounded-4 overflow-hidden" style="background-color: #f4f4f5;">
          <span class="input-group-text border-0 bg-transparent text-muted ps-3">
            <i class="bi bi-search"></i>
          </span>
          <input type="text" id="adminSearchInput" class="form-control border-0 bg-transparent shadow-none py-2 small" placeholder="Buscar por nombre, correo o ID">
        </div>

        <!-- Lista de clientes -->
        <div id="adminClientList" class="d-flex flex-column gap-2">
          <!-- Cliente 1: Saldo > 0 (Protegido) -->
          <div class="admin-client-item active p-3 rounded-4 d-flex justify-content-between align-items-center"
               role="button"
               style="cursor: pointer;"
               data-id="NB-10001"
               data-initials="SC"
               data-name="Sofía Castillo"
               data-email="sofia.castillo@novabank.mx"
               data-since="02 ene 2023"
               data-account="•••• 1001 · Cuenta principal"
               data-balance="72100.40">
            <div class="d-flex align-items-center gap-3">
              <span class="rounded-3 fw-bold d-inline-flex align-items-center justify-content-center bg-white border" style="width: 42px; height: 42px; font-size: 0.85rem;">SC</span>
              <div>
                <div class="fw-bold small">Sofía Castillo</div>
                <small class="text-muted" style="font-size: 0.74rem;">sofia.castillo@novabank.mx · Saldo: $72,100.40</small>
              </div>
            </div>
            <div class="d-flex align-items-center gap-2">
              <span class="badge rounded-pill text-dark" style="background: #d9f99d; font-size: 0.7rem;">Activo</span>
              <i class="bi bi-chevron-right text-muted small"></i>
            </div>
          </div>

          <!-- Cliente 2: Saldo = $0.00 (Elegible para eliminar) -->
          <div class="admin-client-item p-3 rounded-4 d-flex justify-content-between align-items-center"
               role="button"
               style="cursor: pointer;"
               data-id="NB-10002"
               data-initials="LN"
               data-name="Luis Navarro"
               data-email="luis.navarro@novabank.mx"
               data-since="14 ago 2024"
               data-account="•••• 3390 · Cuenta principal"
               data-balance="0.00">
            <div class="d-flex align-items-center gap-3">
              <span class="rounded-3 fw-bold d-inline-flex align-items-center justify-content-center bg-white border" style="width: 42px; height: 42px; font-size: 0.85rem;">LN</span>
              <div>
                <div class="fw-bold small">Luis Navarro</div>
                <small class="text-muted" style="font-size: 0.74rem;">luis.navarro@novabank.mx · Saldo: $0.00</small>
              </div>
            </div>
            <div class="d-flex align-items-center gap-2">
              <span class="badge rounded-pill text-dark" style="background: #d9f99d; font-size: 0.7rem;">Activo</span>
              <i class="bi bi-chevron-right text-muted small"></i>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Columna Derecha: Detalle del cliente seleccionado -->
    <div class="col-lg-5">
      <div id="adminDetailCard" class="bg-white rounded-4 p-4 h-100 border d-flex flex-column justify-content-between">
        <div>
          <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="d-flex align-items-center gap-3">
              <span id="detailInitials" class="rounded-4 fw-bold d-inline-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background: #ecfccb; font-size: 1rem;">SC</span>
              <div>
                <h5 id="detailName" class="fw-bold mb-0">Sofía Castillo</h5>
                <small id="detailId" class="text-muted" style="font-size: 0.74rem;">NB-10001</small>
              </div>
            </div>
            <span class="badge rounded-pill text-dark px-3 py-1" style="background: #ecfccb; font-size: 0.72rem;">Activo</span>
          </div>

          <div class="nb-hero-balance p-4 mb-3">
            <small class="text-secondary d-block mb-1" style="font-size: 0.74rem;">Saldo total</small>
            <div id="detailBalance" class="fw-bold mb-2" style="font-size: 2.1rem; letter-spacing: -0.03em;">$72,100.40</div>
            <small id="detailAccount" class="text-secondary" style="font-size: 0.74rem;">•••• 1001 · Cuenta principal</small>
          </div>

          <div class="row g-2 mb-3">
            <div class="col-6">
              <div class="p-3 rounded-4" style="background-color: #f7f7f8;">
                <small class="text-muted d-block" style="font-size: 0.68rem;">Correo electrónico</small>
                <span id="detailEmail" class="fw-bold d-block text-truncate" style="font-size: 0.78rem;">sofia.castillo@novabank.mx</span>
              </div>
            </div>
            <div class="col-6">
              <div class="p-3 rounded-4" style="background-color: #f7f7f8;">
                <small class="text-muted d-block" style="font-size: 0.68rem;">Cliente desde</small>
                <span id="detailSince" class="fw-bold d-block" style="font-size: 0.78rem;">02 ene 2023</span>
              </div>
            </div>
          </div>

          <a href="actividad.php" class="d-flex justify-content-between align-items-center p-3 rounded-4 border text-decoration-none text-dark mb-4">
            <div class="d-flex align-items-center gap-3">
              <span class="nb-help-icon"><i class="bi bi-bar-chart-line"></i></span>
              <div>
                <div class="fw-bold small">Movimientos</div>
                <small class="text-muted" style="font-size: 0.72rem;">Consultar actividad de la cuenta</small>
              </div>
            </div>
            <i class="bi bi-chevron-right text-muted"></i>
          </a>
        </div>

        <!-- Regla de eliminación -->
        <div class="border-top pt-3">
          <div id="deleteRuleNotice" class="d-flex align-items-center gap-2 text-muted mb-3" style="font-size: 0.74rem;">
            <i class="bi bi-shield-check"></i>
            <span>Saldo mayor a $0.00: selecciona una cuenta en $0.00 (ej. Luis Navarro) para eliminarla.</span>
          </div>
          <button type="button" id="deleteClientBtn" class="btn w-100 py-3 rounded-4 fw-semibold" style="background-color: #f4f4f5; color: #a1a1aa;" disabled>
            <i class="bi bi-trash3 me-2"></i> Eliminar cliente
          </button>
        </div>
      </div>
    </div>

  </div>
</main>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    if (window.__nbAdminReady) return;
    window.__nbAdminReady = true;

    const formatMoney = (num) =>
      num.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

    const adminSearchInput = document.getElementById('adminSearchInput');
    const deleteClientBtn = document.getElementById('deleteClientBtn');
    const deleteRuleNotice = document.getElementById('deleteRuleNotice');
    const adminAlert = document.getElementById('adminAlert');
    const adminDetailCard = document.getElementById('adminDetailCard');
    let selectedClientEl = document.querySelector('.admin-client-item.active');

    function renderAdminDetail(item) {
      if (!item) return;
      selectedClientEl = item;
      const balance = parseFloat(item.dataset.balance || '0');

      document.getElementById('detailInitials').textContent = item.dataset.initials;
      document.getElementById('detailName').textContent = item.dataset.name;
      document.getElementById('detailId').textContent = item.dataset.id;
      document.getElementById('detailBalance').textContent = `$${formatMoney(balance)}`;
      document.getElementById('detailAccount').textContent = item.dataset.account;
      document.getElementById('detailEmail').textContent = item.dataset.email;
      document.getElementById('detailSince').textContent = item.dataset.since;

      if (balance > 0) {
        deleteClientBtn.disabled = true;
        deleteClientBtn.style.backgroundColor = '#f4f4f5';
        deleteClientBtn.style.color = '#a1a1aa';
        deleteRuleNotice.innerHTML =
          '<i class="bi bi-shield-check"></i><span>Este cliente está protegido por tener saldo disponible mayor a $0.00.</span>';
      } else {
        deleteClientBtn.disabled = false;
        deleteClientBtn.style.backgroundColor = '#dc2626';
        deleteClientBtn.style.color = '#ffffff';
        deleteRuleNotice.innerHTML =
          '<i class="bi bi-check-circle text-success"></i><span>Saldo en $0.00: cuenta elegible para baja del sistema.</span>';
      }
    }

    document.querySelectorAll('.admin-client-item').forEach((item) => {
      item.addEventListener('click', function () {
        document.querySelectorAll('.admin-client-item').forEach((c) => c.classList.remove('active'));
        item.classList.add('active');
        renderAdminDetail(item);
      });
    });

    adminSearchInput.addEventListener('input', function () {
      const term = adminSearchInput.value.toLowerCase();
      document.querySelectorAll('.admin-client-item').forEach((item) => {
        const match =
          item.dataset.name.toLowerCase().includes(term) ||
          item.dataset.email.toLowerCase().includes(term) ||
          item.dataset.id.toLowerCase().includes(term);
        item.style.display = match ? 'flex' : 'none';
      });
    });

    deleteClientBtn.addEventListener('click', function () {
      if (!selectedClientEl || deleteClientBtn.disabled) return;

      const clientName = selectedClientEl.dataset.name;
      selectedClientEl.remove();

      const remaining = document.querySelectorAll('.admin-client-item');
      document.getElementById('clientCountBadge').textContent = remaining.length;
      document.getElementById('clientCountLabel').textContent = `${remaining.length} cliente(s) registrado(s)`;

      adminAlert.className = 'alert rounded-4 border-0 mb-3 small';
      adminAlert.style.background = '#ecfccb';
      adminAlert.style.color = '#09090b';
      adminAlert.innerHTML = `<i class="bi bi-check-circle-fill me-2"></i>La cuenta de <strong>${clientName}</strong> fue eliminada correctamente.`;

      if (remaining.length > 0) {
        remaining[0].classList.add('active');
        renderAdminDetail(remaining[0]);
      } else {
        adminDetailCard.innerHTML =
          '<div class="text-center text-muted my-auto py-5">No hay más clientes seleccionados.</div>';
      }
    });
  });
</script>

<?php require_once __DIR__ . '/partials/scripts.php'; ?>