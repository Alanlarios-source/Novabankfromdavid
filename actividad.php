<?php
$pageTitle = 'Actividad';
$activePage = 'actividad';
require_once __DIR__ . '/partials/head.php';
require_once __DIR__ . '/partials/navbar.php';
?>

<main class="nb-main">
  <div class="nb-topbar d-flex justify-content-between align-items-center">
    <h1 class="h3 fw-bold mb-0" style="letter-spacing: -0.02em;">Actividad</h1>
    <button class="btn rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background: #f4f4f5;">
      <i class="bi bi-search"></i>
    </button>
  </div>

  <div class="p-3 p-lg-4">
    <div class="nb-segmented mb-4">
      <button type="button" class="nb-segmented-btn">Semana</button>
      <button type="button" class="nb-segmented-btn active">Mes</button>
      <button type="button" class="nb-segmented-btn">Año</button>
    </div>

    <div class="row g-4">
      <!-- Izquierda: Gráfica de Dona -->
      <div class="col-lg-6">
        <div class="nb-surface-card h-100">
          <div class="text-muted small mb-1">Gastos de junio</div>
          <div class="fw-bold mb-2" style="font-size: 2.35rem; letter-spacing: -0.03em;">
            $12,840<span class="text-muted">.50</span>
          </div>
          <div class="d-flex align-items-center gap-2 mb-4">
            <span class="badge rounded-pill text-dark" style="background: #d9f99d;">↓ 12%</span>
            <small class="text-muted">vs. mayo</small>
          </div>

          <div class="d-flex flex-wrap align-items-center gap-4 pt-2">
            <div class="nb-donut">
              <div class="nb-donut-hole">
                <span class="fw-bold fs-5">64</span>
                <small class="text-muted" style="font-size: 0.7rem;">movimientos</small>
              </div>
            </div>

            <div class="d-flex flex-column gap-3">
              <div class="d-flex align-items-start gap-2">
                <span class="rounded-circle mt-1" style="width: 8px; height: 8px; background: #09090b;"></span>
                <div>
                  <div class="fw-bold small" style="line-height: 1.1;">Vivienda</div>
                  <small class="text-muted" style="font-size: 0.72rem;">$4,620 · 36%</small>
                </div>
              </div>
              <div class="d-flex align-items-start gap-2">
                <span class="rounded-circle mt-1" style="width: 8px; height: 8px; background: #b4f056;"></span>
                <div>
                  <div class="fw-bold small" style="line-height: 1.1;">Alimentos</div>
                  <small class="text-muted" style="font-size: 0.72rem;">$3,210 · 25%</small>
                </div>
              </div>
              <div class="d-flex align-items-start gap-2">
                <span class="rounded-circle mt-1" style="width: 8px; height: 8px; background: #d4d4d8;"></span>
                <div>
                  <div class="fw-bold small" style="line-height: 1.1;">Otros</div>
                  <small class="text-muted" style="font-size: 0.72rem;">$5,010 · 39%</small>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Derecha: Movimientos -->
      <div class="col-lg-6">
        <div class="nb-outline-card h-100">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="fw-bold mb-0">Movimientos</h6>
            <select id="filterMovementType" class="form-select form-select-sm border-0 bg-light" style="width: auto;">
              <option value="all">Todos</option>
              <option value="ingreso">Depósitos / Ingresos</option>
              <option value="gasto">Transferencias / Gastos</option>
            </select>
          </div>

          <div id="movementsListContainer" class="d-flex flex-column">
            <div class="movement-item d-flex justify-content-between align-items-center py-3 border-bottom" data-type="gasto">
              <div class="d-flex align-items-center gap-3">
                <span class="rounded-3 fw-bold text-white d-inline-flex align-items-center justify-content-center" style="width: 42px; height: 42px; background: #dc2626;">N</span>
                <div>
                  <div class="fw-bold small">Netflix</div>
                  <small class="text-muted" style="font-size: 0.75rem;">Entretenimiento · Hoy</small>
                </div>
              </div>
              <span class="fw-bold small">- $299.00</span>
            </div>

            <div class="movement-item d-flex justify-content-between align-items-center py-3 border-bottom" data-type="gasto">
              <div class="d-flex align-items-center gap-3">
                <span class="rounded-3 fw-bold text-white d-inline-flex align-items-center justify-content-center" style="width: 42px; height: 42px; background: #09090b;">U</span>
                <div>
                  <div class="fw-bold small">Uber</div>
                  <small class="text-muted" style="font-size: 0.75rem;">Transporte · Ayer</small>
                </div>
              </div>
              <span class="fw-bold small">- $184.50</span>
            </div>

            <div class="movement-item d-flex justify-content-between align-items-center py-3 border-bottom" data-type="ingreso">
              <div class="d-flex align-items-center gap-3">
                <span class="rounded-3 fw-bold text-dark d-inline-flex align-items-center justify-content-center" style="width: 42px; height: 42px; background: #b4f056;">S</span>
                <div>
                  <div class="fw-bold small">Sofía Martínez</div>
                  <small class="text-muted" style="font-size: 0.75rem;">Transferencia recibida</small>
                </div>
              </div>
              <span class="fw-bold small" style="color: #65a30d;">+ $2,500.00</span>
            </div>

            <div class="movement-item d-flex justify-content-between align-items-center pt-3" data-type="gasto">
              <div class="d-flex align-items-center gap-3">
                <span class="rounded-3 fw-bold text-dark d-inline-flex align-items-center justify-content-center" style="width: 42px; height: 42px; background: #fed7aa;">C</span>
                <div>
                  <div class="fw-bold small">Café Avellaneda</div>
                  <small class="text-muted" style="font-size: 0.75rem;">Alimentos · 18 jun</small>
                </div>
              </div>
              <span class="fw-bold small">- $96.00</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>

<?php require_once __DIR__ . '/partials/scripts.php'; ?>