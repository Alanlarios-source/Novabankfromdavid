document.addEventListener('DOMContentLoaded', () => {
  // Estado persistente de saldo y movimientos en la sesión
  if (!sessionStorage.getItem('nb_balance')) {
    sessionStorage.setItem('nb_balance', '48320.75');
  }
  if (!sessionStorage.getItem('nb_movements')) {
    sessionStorage.setItem('nb_movements', JSON.stringify([]));
  }

  const getBalance = () => parseFloat(sessionStorage.getItem('nb_balance')) || 48320.75;
  const setBalance = (val) => sessionStorage.setItem('nb_balance', val.toFixed(2));
  const getMovements = () => JSON.parse(sessionStorage.getItem('nb_movements') || '[]');
  const addMovement = (mov) => {
    const list = getMovements();
    list.unshift(mov);
    sessionStorage.setItem('nb_movements', JSON.stringify(list));
  };
  const formatMoney = (num) =>
    num.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

  // =========================================================
  // 1. LOGIN (Cliente o Administrador)
  // =========================================================
  const toggleLoginPass = document.getElementById('toggleLoginPass');
  const loginPass = document.getElementById('loginPass');
  if (toggleLoginPass && loginPass) {
    toggleLoginPass.addEventListener('click', () => {
      const isPass = loginPass.type === 'password';
      loginPass.type = isPass ? 'text' : 'password';
      toggleLoginPass.innerHTML = isPass
        ? '<i class="bi bi-eye-slash"></i>'
        : '<i class="bi bi-eye"></i>';
    });
  }

  let selectedLoginRole = 'cliente';
  const loginForm = document.getElementById('loginForm');
  const loginUser = document.getElementById('loginUser');
  const loginRoleHint = document.getElementById('loginRoleHint');
  const loginAlert = document.getElementById('loginAlert');
  const faceIdLoginBtn = document.getElementById('faceIdLoginBtn');

  document.querySelectorAll('[data-login-role]').forEach((btn) => {
    btn.addEventListener('click', () => {
      document.querySelectorAll('[data-login-role]').forEach((b) => b.classList.remove('active'));
      btn.classList.add('active');
      selectedLoginRole = btn.dataset.loginRole;
      const isAdmin = selectedLoginRole === 'admin';
      if (loginUser) loginUser.value = isAdmin ? 'admin@novabank.mx' : 'hola@novabank.mx';
      if (loginRoleHint) {
        loginRoleHint.textContent = isAdmin ? 'Acceso: Panel Administrador' : 'Acceso: Cuenta Cliente';
      }
    });
  });

  function proceedLogin() {
    const userVal = (loginUser?.value || '').trim().toLowerCase();
    const passVal = (loginPass?.value || '').trim();

    if (!userVal || !passVal) {
      if (loginAlert) {
        loginAlert.classList.remove('d-none');
        loginAlert.innerHTML = '<i class="bi bi-exclamation-circle me-2"></i>Ingresa tu usuario y contraseña para continuar.';
      }
      return;
    }

    const isAdmin = selectedLoginRole === 'admin' || userVal.includes('admin');
    sessionStorage.setItem('nb_role', isAdmin ? 'admin' : 'cliente');
    window.location.href = isAdmin ? 'admin.php' : 'dashboard.php';
  }

  if (loginForm) {
    loginForm.addEventListener('submit', (e) => {
      e.preventDefault();
      proceedLogin();
    });
  }

  if (faceIdLoginBtn) {
    faceIdLoginBtn.addEventListener('click', () => {
      const isAdmin = selectedLoginRole === 'admin';
      sessionStorage.setItem('nb_role', isAdmin ? 'admin' : 'cliente');
      window.location.href = isAdmin ? 'admin.php' : 'dashboard.php';
    });
  }

  // =========================================================
  // 2. DASHBOARD (Saldo en tiempo real)
  // =========================================================
  const toggleBalanceBtn = document.getElementById('toggleBalanceBtn');
  const balanceDisplay = document.getElementById('balanceDisplay');
  if (balanceDisplay) {
    const parts = formatMoney(getBalance()).split('.');
    balanceDisplay.innerHTML = `$${parts[0]}<span class="text-secondary">.${parts[1]}</span>`;

    if (toggleBalanceBtn) {
      let hidden = false;
      const realHTML = balanceDisplay.innerHTML;
      toggleBalanceBtn.addEventListener('click', () => {
        hidden = !hidden;
        balanceDisplay.innerHTML = hidden ? '$ ••••••' : realHTML;
        toggleBalanceBtn.innerHTML = hidden
          ? '<i class="bi bi-eye-slash"></i>'
          : '<i class="bi bi-eye"></i>';
      });
    }
  }

  // =========================================================
  // 3. DEPÓSITOS (Ingresar dinero a cuenta propia)
  // =========================================================
  const depositForm = document.getElementById('depositForm');
  const depositAmount = document.getElementById('depositAmount');
  const depositCode = document.getElementById('depositCode');
  const depositCodeCount = document.getElementById('depositCodeCount');
  const summaryDepositAmount = document.getElementById('summaryDepositAmount');
  const summaryDepositTotal = document.getElementById('summaryDepositTotal');
  const depositCurrentBalance = document.getElementById('depositCurrentBalance');
  const depositAlert = document.getElementById('depositAlert');
  const use5000Btn = document.getElementById('use5000Btn');

  if (depositCurrentBalance) {
    depositCurrentBalance.textContent = `$${formatMoney(getBalance())}`;
  }

  function updateDepositSummary() {
    const val = parseFloat(depositAmount?.value || 0) || 0;
    const formatted = `$${formatMoney(val)} MXN`;
    if (summaryDepositAmount) summaryDepositAmount.textContent = formatted;
    if (summaryDepositTotal) summaryDepositTotal.textContent = formatted;
  }

  if (depositAmount) {
    depositAmount.addEventListener('input', updateDepositSummary);
  }

  if (use5000Btn && depositAmount) {
    use5000Btn.addEventListener('click', () => {
      depositAmount.value = '5000.00';
      updateDepositSummary();
    });
  }

  if (depositCode && depositCodeCount) {
    depositCode.addEventListener('input', () => {
      depositCode.value = depositCode.value.replace(/\D/g, '').slice(0, 6);
      depositCodeCount.textContent = `${depositCode.value.length}/6`;
    });
  }

  if (depositForm && depositAlert) {
    depositForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const amount = parseFloat(depositAmount.value || 0);
      const code = depositCode.value.trim();

      if (isNaN(amount) || amount < 100) {
        depositAlert.className = 'alert alert-danger rounded-4 border-0 mb-3 small';
        depositAlert.innerHTML = '<i class="bi bi-exclamation-circle me-2"></i>El monto mínimo para depositar es de <strong>$100.00 MXN</strong>.';
        return;
      }

      if (code.length !== 6) {
        depositAlert.className = 'alert alert-danger rounded-4 border-0 mb-3 small';
        depositAlert.innerHTML = '<i class="bi bi-shield-exclamation me-2"></i>Ingresa el código de validación completo de <strong>6 dígitos</strong>.';
        return;
      }

      const newBalance = getBalance() + amount;
      setBalance(newBalance);
      if (depositCurrentBalance) depositCurrentBalance.textContent = `$${formatMoney(newBalance)}`;

      addMovement({
        type: 'ingreso',
        initials: 'DP',
        bg: '#b4f056',
        color: '#09090b',
        title: 'Depósito a cuenta',
        subtitle: 'Abono directo · Hoy',
        amountText: `+ $${formatMoney(amount)}`,
        isPositive: true
      });

      depositAlert.className = 'alert rounded-4 border-0 mb-3 small';
      depositAlert.style.background = '#ecfccb';
      depositAlert.style.color = '#09090b';
      depositAlert.innerHTML = `
        <i class="bi bi-check-circle-fill me-2"></i>
        <strong>Depósito exitoso:</strong> Se agregaron <strong>$${formatMoney(amount)} MXN</strong>. Tu nuevo saldo es <strong>$${formatMoney(newBalance)} MXN</strong>.
      `;

      depositForm.reset();
      if (depositCodeCount) depositCodeCount.textContent = '0/6';
      updateDepositSummary();
    });
  }

  // =========================================================
  // 4. TRANSFERENCIAS (Solo hacia otras cuentas)
  // =========================================================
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

  if (transferAvailableBalance) {
    transferAvailableBalance.textContent = `$${formatMoney(getBalance())}`;
  }

  function refreshTransferButtonState() {
    if (!submitTransferBtn) return;
    const numericAmount = parseFloat(rawAmount) || 0;
    const hasValidCode = (transferCode?.value.length || 0) === 6;
    const isReady = numericAmount > 0 && hasValidCode && currentRecipient.name.trim() !== '';
    submitTransferBtn.style.backgroundColor = isReady ? '#09090b' : '#bcbcc0';
  }

  function handleKeypadInput(key) {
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
    if (transferAmountDisplay) transferAmountDisplay.textContent = rawAmount;
    refreshTransferButtonState();
  }

  // Clic en teclado en pantalla
  document.querySelectorAll('.nb-keypad-btn').forEach((keyBtn) => {
    keyBtn.addEventListener('click', () => handleKeypadInput(keyBtn.dataset.key));
  });

  // También permitir escribir el monto con el teclado de la computadora
  if (transferAmountDisplay) {
    document.addEventListener('keydown', (e) => {
      const activeTag = document.activeElement?.tagName;
      if (activeTag === 'INPUT' || activeTag === 'TEXTAREA') return;
      if (/^\d$/.test(e.key) || e.key === '.') {
        handleKeypadInput(e.key);
      } else if (e.key === 'Backspace') {
        handleKeypadInput('del');
      }
    });
  }

  // Selección de contacto frecuente
  document.querySelectorAll('.frequent-contact').forEach((btn) => {
    btn.addEventListener('click', () => {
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

  // Búsqueda o captura manual de destinatario
  if (recipientSearchInput) {
    recipientSearchInput.addEventListener('input', () => {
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
  }

  if (transferConcept && conceptCount) {
    transferConcept.addEventListener('input', () => {
      conceptCount.textContent = `${transferConcept.value.length}/30`;
    });
  }

  if (transferCode && transferCodeCount) {
    transferCode.addEventListener('input', () => {
      transferCode.value = transferCode.value.replace(/\D/g, '').slice(0, 6);
      transferCodeCount.textContent = `${transferCode.value.length}/6`;
      refreshTransferButtonState();
    });
  }

  if (submitTransferBtn && transferAlert) {
    submitTransferBtn.addEventListener('click', () => {
      const amount = parseFloat(rawAmount) || 0;
      const balance = getBalance();
      const code = transferCode?.value || '';
      const concept = (transferConcept?.value || '').trim() || 'Transferencia SPEI';

      if (
        currentRecipient.name.toLowerCase().includes('mariana') ||
        currentRecipient.account.includes('4821')
      ) {
        transferAlert.className = 'alert alert-danger rounded-4 border-0 mb-4 small';
        transferAlert.innerHTML = '<i class="bi bi-x-circle me-2"></i>No puedes transferir dinero a tu propia cuenta. Usa la opción <strong>Depositar</strong>.';
        return;
      }

      if (amount <= 0) {
        transferAlert.className = 'alert alert-danger rounded-4 border-0 mb-4 small';
        transferAlert.innerHTML = '<i class="bi bi-exclamation-circle me-2"></i>Ingresa una cantidad mayor a <strong>$0.00</strong>.';
        return;
      }

      if (amount > balance) {
        transferAlert.className = 'alert alert-danger rounded-4 border-0 mb-4 small';
        transferAlert.innerHTML = '<i class="bi bi-exclamation-triangle me-2"></i><strong>Saldo insuficiente</strong> para realizar esta transferencia.';
        return;
      }

      if (code.length !== 6) {
        transferAlert.className = 'alert alert-danger rounded-4 border-0 mb-4 small';
        transferAlert.innerHTML = '<i class="bi bi-shield-exclamation me-2"></i>Ingresa el <strong>código de validación</strong> de 6 dígitos.';
        return;
      }

      const updated = balance - amount;
      setBalance(updated);
      if (transferAvailableBalance) transferAvailableBalance.textContent = `$${formatMoney(updated)}`;

      addMovement({
        type: 'gasto',
        initials: currentRecipient.initials,
        bg: '#09090b',
        color: '#ffffff',
        title: currentRecipient.name,
        subtitle: `${concept} · Hoy`,
        amountText: `- $${formatMoney(amount)}`,
        isPositive: false
      });

      transferAlert.className = 'alert rounded-4 border-0 mb-4 small';
      transferAlert.style.background = '#ecfccb';
      transferAlert.style.color = '#09090b';
      transferAlert.innerHTML = `
        <i class="bi bi-check-circle-fill me-2"></i>
        <strong>Transferencia enviada:</strong> Enviaste <strong>$${formatMoney(amount)} MXN</strong> a <strong>${currentRecipient.name}</strong>. Saldo restante: <strong>$${formatMoney(updated)} MXN</strong>.
      `;

      rawAmount = '0';
      if (transferAmountDisplay) transferAmountDisplay.textContent = '0';
      if (transferCode) transferCode.value = '';
      if (transferCodeCount) transferCodeCount.textContent = '0/6';
      if (transferConcept) transferConcept.value = '';
      if (conceptCount) conceptCount.textContent = '0/30';
      refreshTransferButtonState();
    });
  }

  // =========================================================
  // 5. ACTIVIDAD (Renderizar movimientos recientes + filtro)
  // =========================================================
  const movementsListContainer = document.getElementById('movementsListContainer');
  if (movementsListContainer) {
    const savedMovements = getMovements();
    savedMovements.reverse().forEach((m) => {
      const row = document.createElement('div');
      row.className = 'movement-item d-flex justify-content-between align-items-center py-3 border-bottom';
      row.dataset.type = m.type;
      row.innerHTML = `
        <div class="d-flex align-items-center gap-3">
          <span class="rounded-3 fw-bold d-inline-flex align-items-center justify-content-center" style="width: 42px; height: 42px; background: ${m.bg}; color: ${m.color};">${m.initials}</span>
          <div>
            <div class="fw-bold small">${m.title}</div>
            <small class="text-muted" style="font-size: 0.75rem;">${m.subtitle}</small>
          </div>
        </div>
        <span class="fw-bold small" style="color: ${m.isPositive ? '#65a30d' : '#09090b'};">${m.amountText}</span>
      `;
      movementsListContainer.prepend(row);
    });
  }

  const filterMovementType = document.getElementById('filterMovementType');
  if (filterMovementType) {
    filterMovementType.addEventListener('change', () => {
      const val = filterMovementType.value;
      document.querySelectorAll('.movement-item').forEach((item) => {
        item.style.display = val === 'all' || item.dataset.type === val ? 'flex' : 'none';
      });
    });
  }

  // =========================================================
  // 6. PANEL ADMINISTRADOR (admin.php)
  // =========================================================
  const adminSearchInput = document.getElementById('adminSearchInput');
  const deleteClientBtn = document.getElementById('deleteClientBtn');
  const deleteRuleNotice = document.getElementById('deleteRuleNotice');
  const adminAlert = document.getElementById('adminAlert');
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

    if (deleteClientBtn && deleteRuleNotice) {
      if (balance > 0) {
        deleteClientBtn.disabled = true;
        deleteClientBtn.style.backgroundColor = '#f4f4f5';
        deleteClientBtn.style.color = '#a1a1aa';
        deleteRuleNotice.innerHTML = '<i class="bi bi-shield-check"></i><span>Este cliente está protegido por las reglas del sistema.</span>';
      } else {
        deleteClientBtn.disabled = false;
        deleteClientBtn.style.backgroundColor = '#fee2e2';
        deleteClientBtn.style.color = '#dc2626';
        deleteRuleNotice.innerHTML = '<i class="bi bi-check-circle text-success"></i><span>Saldo en $0.00: cuenta elegible para baja del sistema.</span>';
      }
    }
  }

  document.querySelectorAll('.admin-client-item').forEach((item) => {
    item.addEventListener('click', () => {
      document.querySelectorAll('.admin-client-item').forEach((c) => c.classList.remove('active'));
      item.classList.add('active');
      renderAdminDetail(item);
    });
  });

  if (adminSearchInput) {
    adminSearchInput.addEventListener('input', () => {
      const term = adminSearchInput.value.toLowerCase();
      document.querySelectorAll('.admin-client-item').forEach((item) => {
        const match =
          item.dataset.name.toLowerCase().includes(term) ||
          item.dataset.email.toLowerCase().includes(term) ||
          item.dataset.id.toLowerCase().includes(term);
        item.style.display = match ? 'flex' : 'none';
      });
    });
  }

  if (deleteClientBtn) {
    deleteClientBtn.addEventListener('click', () => {
      if (!selectedClientEl || deleteClientBtn.disabled) return;
      const clientName = selectedClientEl.dataset.name;
      selectedClientEl.remove();

      const remaining = document.querySelectorAll('.admin-client-item');
      document.getElementById('clientCountBadge').textContent = remaining.length;
      document.getElementById('clientCountLabel').textContent = `${remaining.length} clientes registrados`;

      if (adminAlert) {
        adminAlert.className = 'alert rounded-4 border-0 mb-3 small';
        adminAlert.style.background = '#ecfccb';
        adminAlert.style.color = '#09090b';
        adminAlert.innerHTML = `<i class="bi bi-check-circle-fill me-2"></i>El cliente <strong>${clientName}</strong> fue eliminado correctamente.`;
      }

      if (remaining.length > 0) {
        remaining[0].classList.add('active');
        renderAdminDetail(remaining[0]);
      }
    });
  }

  // =========================================================
  // 7. TARJETAS, PERFIL Y METAS
  // =========================================================
  const toggleCardDataBtn = document.getElementById('toggleCardDataBtn');
  const cardNumberText = document.getElementById('cardNumberText');
  const cardExpText = document.getElementById('cardExpText');
  const cardCvvText = document.getElementById('cardCvvText');
  if (toggleCardDataBtn && cardNumberText) {
    let visible = false;
    toggleCardDataBtn.addEventListener('click', () => {
      visible = !visible;
      cardNumberText.textContent = visible ? '4532 8910 2345 4821' : '•••• •••• •••• 4821';
      cardExpText.textContent = visible ? '09/29' : '••/••';
      cardCvvText.textContent = visible ? '814' : '•••';
      toggleCardDataBtn.innerHTML = visible
        ? '<i class="bi bi-eye-slash me-1"></i> Ocultar datos'
        : '<i class="bi bi-eye me-1"></i> Mostrar datos';
    });
  }

  const freezeCardSwitch = document.getElementById('freezeCardSwitch');
  const virtualCardEl = document.getElementById('virtualCardEl');
  if (freezeCardSwitch && virtualCardEl) {
    freezeCardSwitch.addEventListener('change', () => {
      virtualCardEl.style.opacity = freezeCardSwitch.checked ? '0.45' : '1';
    });
  }

  const copyClabeBtn = document.getElementById('copyClabeBtn');
  const clabeNumber = document.getElementById('clabeNumber');
  if (copyClabeBtn && clabeNumber) {
    copyClabeBtn.addEventListener('click', () => {
      navigator.clipboard?.writeText(clabeNumber.textContent.replace(/\s+/g, ''));
      copyClabeBtn.innerHTML = '<i class="bi bi-check2 me-2"></i>CLABE copiada';
      setTimeout(() => {
        copyClabeBtn.innerHTML = '<i class="bi bi-copy me-2"></i>Copiar CLABE';
      }, 2000);
    });
  }

  document.querySelectorAll('.btn-goal-add').forEach((btn) => {
    btn.addEventListener('click', () => {
      const bar = document.getElementById(btn.dataset.goal);
      if (!bar) return;
      const current = parseInt(bar.style.width, 10) || 0;
      bar.style.width = `${Math.min(100, current + 10)}%`;
    });
  });
});