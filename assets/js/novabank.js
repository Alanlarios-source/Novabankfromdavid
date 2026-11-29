document.addEventListener('DOMContentLoaded', () => {
  // 1. Mostrar/ocultar contraseña en Login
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

  // 2. Ocultar/mostrar saldo en Dashboard
  const toggleBalanceBtn = document.getElementById('toggleBalanceBtn');
  const balanceDisplay = document.getElementById('balanceDisplay');
  if (toggleBalanceBtn && balanceDisplay) {
    let hidden = false;
    const originalHTML = balanceDisplay.innerHTML;
    toggleBalanceBtn.addEventListener('click', () => {
      hidden = !hidden;
      balanceDisplay.innerHTML = hidden ? '$ ••••••' : originalHTML;
      toggleBalanceBtn.innerHTML = hidden
        ? '<i class="bi bi-eye-slash"></i>'
        : '<i class="bi bi-eye"></i>';
    });
  }

  // 3. Mostrar/ocultar datos y congelar en Tarjetas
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

  // Tabs Virtual / Física
  document.querySelectorAll('[data-card-type]').forEach((btn) => {
    btn.addEventListener('click', () => {
      document.querySelectorAll('[data-card-type]').forEach((b) => b.classList.remove('active'));
      btn.classList.add('active');
      if (cardNumberText) {
        cardNumberText.textContent = btn.dataset.cardType === 'fisica'
          ? '•••• •••• •••• 9014'
          : '•••• •••• •••• 4821';
      }
    });
  });

  // 4. Filtro de movimientos en Actividad
  const filterMovementType = document.getElementById('filterMovementType');
  if (filterMovementType) {
    filterMovementType.addEventListener('change', () => {
      const val = filterMovementType.value;
      document.querySelectorAll('.movement-item').forEach((item) => {
        item.style.display = (val === 'all' || item.dataset.type === val) ? 'flex' : 'none';
      });
    });
  }

  // 5. Copiar CLABE en Perfil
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

  // 6. Simulación de transferencia
  const transferForm = document.getElementById('transferForm');
  const transferToast = document.getElementById('transferToast');
  if (transferForm && transferToast) {
    transferForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const name = document.getElementById('destName').value;
      const amount = parseFloat(document.getElementById('destAmount').value || 0).toFixed(2);
      transferToast.classList.remove('d-none');
      transferToast.innerHTML = `<strong>Transferencia enviada:</strong> $${amount} MXN a ${name}.`;
      transferForm.reset();
    });
  }

  // 7. Abonar a metas
  document.querySelectorAll('.btn-goal-add').forEach((btn) => {
    btn.addEventListener('click', () => {
      const bar = document.getElementById(btn.dataset.goal);
      if (!bar) return;
      const current = parseInt(bar.style.width, 10) || 0;
      bar.style.width = `${Math.min(100, current + 10)}%`;
    });
  });
});