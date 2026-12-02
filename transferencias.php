<?php
$pageTitle = 'Transferir';
$activePage = 'dashboard';
require_once __DIR__ . '/partials/head.php';
require_once __DIR__ . '/partials/navbar.php';
?>

<main class="nb-main">
  <div class="nb-topbar d-flex justify-content-between align-items-center">
    <div class="d-flex align-items-center gap-3">
      <a href="dashboard.php" class="btn rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 38px; height: 38px; background: #f4f4f5;">
        <i class="bi bi-chevron-left text-dark"></i>
      </a>
      <h1 class="h4 fw-bold mb-0" style="letter-spacing: -0.02em;">Transferir</h1>
    </div>
    <a href="actividad.php" class="btn btn-nb-soft py-2 px-3 small">Ver movimientos</a>
  </div>

  <div class="p-3 p-lg-5">
    <div id="transferAlert" class="alert d-none rounded-4 border-0 mb-4 small" role="alert"></div>

    <div class="row g-5 align-items-start">
      <!-- Columna Izquierda: Buscador y Frecuentes -->
      <div class="col-lg-6">
        <div class="input-group mb-4 rounded-4 overflow-hidden" style="background-color: #f4f4f5;">
          <span class="input-group-text border-0 bg-transparent text-muted ps-3">
            <i class="bi bi-search"></i>
          </span>
          <input type="text" id="recipientSearchInput" class="form-control border-0 bg-transparent shadow-none py-3 small" placeholder="Buscar por nombre o cuenta destino">
        </div>

        <div class="d-flex justify-content-between align-items-center mb-3">
          <h6 class="fw-bold mb-0">Frecuentes</h6>
          <span class="text-muted small">Otras cuentas</span>
        </div>

        <div class="d-flex justify-content-between text-center gap-2 mb-4">
          <button type="button" class="btn p-0 border-0 bg-transparent frequent-contact active" data-name="Ana Sánchez" data-account="646180157011223344" data-initials="AS">
            <span class="nb-freq-avatar mx-auto mb-1" style="background: #fed7aa;">AS</span>
            <small class="text-muted d-block" style="font-size: 0.72rem;">Ana</small>
          </button>

          <button type="button" class="btn p-0 border-0 bg-transparent frequent-contact" data-name="Diego López" data-account="646180157055667788" data-initials="DL">
            <span class="nb-freq-avatar mx-auto mb-1" style="background: #dbeafe;">DL</span>
            <small class="text-muted d-block" style="font-size: 0.72rem;">Diego</small>
          </button>

          <button type="button" class="btn p-0 border-0 bg-transparent frequent-contact" data-name="Sofía Castillo" data-account="646180157099887766" data-initials="SC">
            <span class="nb-freq-avatar mx-auto mb-1" style="background: #b4f056;">SC</span>
            <small class="text-muted d-block" style="font-size: 0.72rem;">Sofía</small>
          </button>

          <button type="button" class="btn p-0 border-0 bg-transparent frequent-contact" data-name="Rosa Mendoza" data-account="646180157044332211" data-initials="RM">
            <span class="nb-freq-avatar mx-auto mb-1" style="background: #fce7f3;">RM</span>
            <small class="text-muted d-block" style="font-size: 0.72rem;">Mamá</small>
          </button>

          <button type="button" class="btn p-0 border-0 bg-transparent frequent-contact" data-name="Jorge Pérez" data-account="646180157077889900" data-initials="JP">
            <span class="nb-freq-avatar mx-auto mb-1" style="background: #e4e4e7;">JP</span>
            <small class="text-muted d-block" style="font-size: 0.72rem;">Jorge</small>
          </button>
        </div>

        <!-- Tarjeta destinatario seleccionado -->
        <div class="nb-outline-card p-3 d-flex justify-content-between align-items-center">
          <div class="d-flex align-items-center gap-3">
            <span id="selectedRecipientInitials" class="rounded-3 fw-bold d-inline-flex align-items-center justify-content-center" style="width: 44px; height: 44px; background: #b4f056; font-size: 0.9rem;">AS</span>
            <div>
              <small class="text-muted d-block" style="font-size: 0.7rem;">Enviar a</small>
              <div id="selectedRecipientName" class="fw-bold small">Ana Sánchez</div>
              <small id="selectedRecipientAccount" class="text-muted" style="font-size: 0.7rem;">Cuenta: 646180157011223344</small>
            </div>
          </div>
          <i class="bi bi-check-circle-fill text-success"></i>
        </div>
      </div>

      <!-- Columna Derecha: Monto, Concepto, Código y Teclado -->
      <div class="col-lg-6">
        <div class="mx-auto" style="max-width: 390px;">
          <div class="text-center mb-3">
            <small class="text-muted d-block mb-1" style="font-size: 0.78rem;">¿Cuánto quieres enviar?</small>
            <div class="fw-bold" style="font-size: 2.75rem; letter-spacing: -0.03em; line-height: 1.1;">
              <span class="fs-4 align-top me-1">$</span><span id="transferAmountDisplay">0</span>
            </div>
            <small class="text-muted" style="font-size: 0.74rem;">
              Saldo disponible: <strong id="transferAvailableBalance">$48,320.75</strong>
            </small>
          </div>

          <!-- Concepto -->
          <div class="d-flex align-items-center border-bottom pb-2 mb-3">
            <input type="text" id="transferConcept" class="form-control border-0 shadow-none text-center small p-0" maxlength="30" placeholder="Agregar concepto">
            <small id="conceptCount" class="text-muted" style="font-size: 0.72rem;">0/30</small>
          </div>

          <!-- Código de validación -->
          <div class="d-flex align-items-center border rounded-4 px-3 py-2 mb-1 bg-white">
            <i class="bi bi-shield-check text-dark me-2"></i>
            <input type="text" id="transferCode" class="form-control border-0 shadow-none small" maxlength="6" inputmode="numeric" placeholder="Código de validación (6 dígitos)">
            <small id="transferCodeCount" class="text-muted" style="font-size: 0.72rem;">0/6</small>
          </div>
          <small class="text-muted d-block text-center mb-3" style="font-size: 0.7rem;">
            Ingresa 6 dígitos (ejemplo: <strong>123456</strong>)
          </small>

          <!-- Teclado numérico -->
          <div class="row g-2 text-center mb-4">
            <div class="col-4"><button type="button" class="btn nb-keypad-btn" data-key="1">1</button></div>
            <div class="col-4"><button type="button" class="btn nb-keypad-btn" data-key="2">2</button></div>
            <div class="col-4"><button type="button" class="btn nb-keypad-btn" data-key="3">3</button></div>
            <div class="col-4"><button type="button" class="btn nb-keypad-btn" data-key="4">4</button></div>
            <div class="col-4"><button type="button" class="btn nb-keypad-btn" data-key="5">5</button></div>
            <div class="col-4"><button type="button" class="btn nb-keypad-btn" data-key="6">6</button></div>
            <div class="col-4"><button type="button" class="btn nb-keypad-btn" data-key="7">7</button></div>
            <div class="col-4"><button type="button" class="btn nb-keypad-btn" data-key="8">8</button></div>
            <div class="col-4"><button type="button" class="btn nb-keypad-btn" data-key="9">9</button></div>
            <div class="col-4"><button type="button" class="btn nb-keypad-btn" data-key=".">.</button></div>
            <div class="col-4"><button type="button" class="btn nb-keypad-btn" data-key="0">0</button></div>
            <div class="col-4"><button type="button" class="btn nb-keypad-btn" data-key="del"><i class="bi bi-backspace"></i></button></div>
          </div>

          <button type="button" id="submitTransferBtn" class="btn w-100 py-3 rounded-4 fw-semibold" style="background-color: #bcbcc0; color: #ffffff;">
            Transferir <i class="bi bi-arrow-up-right ms-1"></i>
          </button>
        </div>
      </div>

    </div>
  </div>
</main>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    if (window.__nbTransferReady) return;
    window.__nbTransferReady = true;

    if (!sessionStorage.getItem('nb_balance')) {
      sessionStorage.setItem('nb_balance', '48320.75');
    }
    if (!sessionStorage.getItem('nb_movements')) {
      sessionStorage.setItem('nb_movements', JSON.stringify([]));
    }

    const getBalance = () => parseFloat(sessionStorage.getItem('nb_balance')) || 48320.75;
    const setBalance = (val) => sessionStorage.setItem('nb_balance', val.toFixed(2));
    const formatMoney = (num) =>
      num.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

    const transferAmountDisplay = document.getElementById('transferAmountDisplay');
    const transferAvailableBalance = document.getElementById('transferAvailableBalance');
    const transferConcept = document.getElementById('transferConcept');
    const conceptCount = document.getElementById('conceptCount');
    const transferCode = document.getElementById('transferCode');
    const transferCodeCount = document.getElementById('transferCodeCount');
    const submitTransferBtn = document.getElementById('submitTransferBtn');
    const transferAlert = document.getElementById('transferAlert');
    const recipientSearchInput = document.getElementById('recipientSearchInput');

    let rawAmount = '0';
    let currentRecipient = {
      name: 'Ana Sánchez',
      account: '646180157011223344',
      initials: 'AS'
    };

    transferAvailableBalance.textContent = `$${formatMoney(getBalance())}`;

    function refreshButton() {
      const amount = parseFloat(rawAmount) || 0;
      const validCode = transferCode.value.length === 6;
      submitTransferBtn.style.backgroundColor = amount > 0 && validCode ? '#09090b' : '#bcbcc0';
    }

    function pushKey(key) {
      if (key === 'del') {
        rawAmount = rawAmount.length > 1 ? rawAmount.slice(0, -1) : '0';
      } else if (key === '.') {
        if (!rawAmount.includes('.')) rawAmount += '.';
      } else if (/^\d$/.test(key)) {
        if (rawAmount === '0') {
          rawAmount = key;
        } else if (rawAmount.length < 9) {
          rawAmount += key;
        }
      }
      transferAmountDisplay.textContent = rawAmount;
      refreshButton();
    }

    document.querySelectorAll('.nb-keypad-btn').forEach((btn) => {
      btn.addEventListener('click', function () {
        pushKey(btn.dataset.key);
      });
    });

    document.addEventListener('keydown', function (e) {
      const tag = document.activeElement?.tagName;
      if (tag === 'INPUT' || tag === 'TEXTAREA') return;
      if (/^\d$/.test(e.key) || e.key === '.') pushKey(e.key);
      if (e.key === 'Backspace') pushKey('del');
    });

    document.querySelectorAll('.frequent-contact').forEach((btn) => {
      btn.addEventListener('click', function () {
        document.querySelectorAll('.frequent-contact').forEach((b) => b.classList.remove('active'));
        btn.classList.add('active');
        currentRecipient = {
          name: btn.dataset.name,
          account: btn.dataset.account,
          initials: btn.dataset.initials
        };
        document.getElementById('selectedRecipientName').textContent = currentRecipient.name;
        document.getElementById('selectedRecipientAccount').textContent = `Cuenta: ${currentRecipient.account}`;
        document.getElementById('selectedRecipientInitials').textContent = currentRecipient.initials;
      });
    });

    recipientSearchInput.addEventListener('input', function () {
      const val = recipientSearchInput.value.trim();
      if (val.length > 0) {
        currentRecipient = {
          name: val,
          account: /^\d+$/.test(val) ? val : 'Cuenta externa verificada',
          initials: val.slice(0, 2).toUpperCase()
        };
        document.getElementById('selectedRecipientName').textContent = currentRecipient.name;
        document.getElementById('selectedRecipientAccount').textContent = `Cuenta: ${currentRecipient.account}`;
        document.getElementById('selectedRecipientInitials').textContent = currentRecipient.initials;
      }
    });

    transferConcept.addEventListener('input', function () {
      conceptCount.textContent = `${transferConcept.value.length}/30`;
    });

    transferCode.addEventListener('input', function () {
      transferCode.value = transferCode.value.replace(/\D/g, '').slice(0, 6);
      transferCodeCount.textContent = `${transferCode.value.length}/6`;
      refreshButton();
    });

    submitTransferBtn.addEventListener('click', function () {
      const amount = parseFloat(rawAmount) || 0;
      const balance = getBalance();
      const code = transferCode.value;
      const concept = transferConcept.value.trim() || 'Transferencia SPEI';

      if (
        currentRecipient.name.toLowerCase().includes('mariana') ||
        currentRecipient.account.includes('4821')
      ) {
        transferAlert.className = 'alert alert-danger rounded-4 border-0 mb-4 small';
        transferAlert.innerHTML =
          '<i class="bi bi-x-circle me-2"></i>No puedes transferir dinero a tu propia cuenta. Usa la opción <strong>Depositar</strong>.';
        return;
      }

      if (amount <= 0) {
        transferAlert.className = 'alert alert-danger rounded-4 border-0 mb-4 small';
        transferAlert.innerHTML =
          '<i class="bi bi-exclamation-circle me-2"></i>Ingresa una cantidad mayor a <strong>$0.00</strong>.';
        return;
      }

      if (amount > balance) {
        transferAlert.className = 'alert alert-danger rounded-4 border-0 mb-4 small';
        transferAlert.innerHTML =
          '<i class="bi bi-exclamation-triangle me-2"></i><strong>Saldo insuficiente</strong> para realizar esta transferencia.';
        return;
      }

      if (code.length !== 6) {
        transferAlert.className = 'alert alert-danger rounded-4 border-0 mb-4 small';
        transferAlert.innerHTML =
          '<i class="bi bi-shield-exclamation me-2"></i>Ingresa el <strong>código de validación</strong> de 6 dígitos.';
        return;
      }

      const updated = balance - amount;
      setBalance(updated);
      transferAvailableBalance.textContent = `$${formatMoney(updated)}`;

      const list = JSON.parse(sessionStorage.getItem('nb_movements') || '[]');
      list.unshift({
        type: 'gasto',
        initials: currentRecipient.initials,
        bg: '#09090b',
        color: '#ffffff',
        title: currentRecipient.name,
        subtitle: `${concept} · Hoy`,
        amountText: `- $${formatMoney(amount)}`,
        isPositive: false
      });
      sessionStorage.setItem('nb_movements', JSON.stringify(list));

      transferAlert.className = 'alert rounded-4 border-0 mb-4 small';
      transferAlert.style.background = '#ecfccb';
      transferAlert.style.color = '#09090b';
      transferAlert.innerHTML = `
        <i class="bi bi-check-circle-fill me-2"></i>
        <strong>Transferencia enviada:</strong> Enviaste <strong>$${formatMoney(amount)} MXN</strong> a <strong>${currentRecipient.name}</strong>. Saldo restante: <strong>$${formatMoney(updated)} MXN</strong>.
      `;

      rawAmount = '0';
      transferAmountDisplay.textContent = '0';
      transferCode.value = '';
      transferCodeCount.textContent = '0/6';
      transferConcept.value = '';
      conceptCount.textContent = '0/30';
      refreshButton();
    });
  });
</script>

<?php require_once __DIR__ . '/partials/scripts.php'; ?>