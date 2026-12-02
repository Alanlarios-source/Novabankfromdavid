<?php
$pageTitle = 'Iniciar sesión';
require_once __DIR__ . '/partials/head.php';
?>

<div class="container-fluid p-3 p-lg-4 min-vh-100 d-flex align-items-center">
  <div class="row g-0 w-100 align-items-stretch">
    
    <!-- Panel Izquierdo Oscuro (Escritorio) -->
    <div class="col-lg-6 d-none d-lg-flex flex-column justify-content-between p-4 p-xl-5 nb-login-dark-panel">
      <div class="nb-ring nb-login-ring-1"></div>
      <div class="nb-ring nb-login-ring-2"></div>
      <div class="nb-login-lime-core"></div>

      <div class="position-relative" style="z-index: 2;">
        <a href="index.php" class="btn rounded-circle text-white d-inline-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background: rgba(255,255,255,0.12);">
          <i class="bi bi-chevron-left"></i>
        </a>
      </div>

      <div class="position-relative" style="z-index: 2;">
        <h2 class="text-white fw-bold mb-0" style="font-size: 2.35rem; letter-spacing: -0.03em;">
          Tu banca, siempre contigo.
        </h2>
      </div>
    </div>

    <!-- Panel Derecho: Formulario -->
    <div class="col-lg-6 d-flex flex-column justify-content-between px-3 px-sm-5 py-4">
      <div class="d-lg-none">
        <a href="index.php" class="btn rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background: #f4f4f5;">
          <i class="bi bi-chevron-left text-dark"></i>
        </a>
      </div>

      <div class="mx-auto w-100 my-auto py-4" style="max-width: 390px;">
        <div class="d-inline-flex align-items-center justify-content-center bg-black text-white fw-bold mb-4" style="width: 48px; height: 48px; border-radius: 14px; font-size: 1.25rem;">
          nb
        </div>

        <h1 class="fw-bold mb-1" style="font-size: 2rem; letter-spacing: -0.03em;">Qué gusto verte</h1>
        <p class="text-muted small mb-4">Selecciona tu perfil e ingresa tus datos.</p>

        <!-- Selector de Rol -->
        <div class="nb-segmented w-100 mb-4" role="tablist">
          <button type="button" id="roleClienteBtn" class="nb-segmented-btn active flex-fill" style="cursor: pointer;">
            Cliente
          </button>
          <button type="button" id="roleAdminBtn" class="nb-segmented-btn flex-fill" style="cursor: pointer;">
            Administrador
          </button>
        </div>

        <div id="loginAlert" class="alert alert-danger d-none rounded-4 border-0 mb-3 small" role="alert"></div>

        <form id="loginForm" action="dashboard.php" method="POST">
          <div class="mb-3">
            <label for="loginUser" class="form-label small fw-bold mb-1">Teléfono o correo</label>
            <input type="text" id="loginUser" class="form-control nb-input" value="hola@novabank.mx" placeholder="hola@novabank.mx" required>
          </div>

          <div class="mb-2">
            <label for="loginPass" class="form-label small fw-bold mb-1">Contraseña</label>
            <div class="position-relative">
              <input type="password" id="loginPass" class="form-control nb-input pe-5" value="12345678" placeholder="••••••••••••" required>
              <button type="button" id="toggleLoginPass" class="btn border-0 bg-transparent text-muted position-absolute top-50 end-0 translate-middle-y pe-3">
                <i class="bi bi-eye"></i>
              </button>
            </div>
          </div>

          <div class="d-flex justify-content-between align-items-center mb-4">
            <small id="loginRoleHint" class="text-muted" style="font-size: 0.72rem;">Acceso: Cuenta Cliente</small>
            <a href="#" class="text-muted text-decoration-none" style="font-size: 0.78rem;">¿Olvidaste tu contraseña?</a>
          </div>

          <button type="submit" id="loginSubmitBtn" class="btn btn-nb-black w-100 py-3">
            Iniciar sesión
          </button>

          <div class="d-flex align-items-center gap-3 my-3">
            <hr class="flex-grow-1 m-0" style="border-color: #e4e4e7;">
            <span class="text-muted" style="font-size: 0.78rem;">o continúa con</span>
            <hr class="flex-grow-1 m-0" style="border-color: #e4e4e7;">
          </div>

          <button type="button" id="faceIdLoginBtn" class="btn btn-nb-soft w-100 py-3 d-flex align-items-center justify-content-center gap-2">
            <i class="bi bi-upc-scan"></i> Face ID
          </button>
        </form>
      </div>

      <p class="text-center text-muted mb-0" style="font-size: 0.8rem;">
        ¿Aún no tienes cuenta? <a href="registro.php" class="text-dark fw-bold text-decoration-none">Ábrela en minutos</a>
      </p>
    </div>

  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    let currentRole = 'cliente';

    const roleClienteBtn = document.getElementById('roleClienteBtn');
    const roleAdminBtn = document.getElementById('roleAdminBtn');
    const loginForm = document.getElementById('loginForm');
    const loginUser = document.getElementById('loginUser');
    const loginPass = document.getElementById('loginPass');
    const loginRoleHint = document.getElementById('loginRoleHint');
    const loginAlert = document.getElementById('loginAlert');
    const toggleLoginPass = document.getElementById('toggleLoginPass');
    const faceIdLoginBtn = document.getElementById('faceIdLoginBtn');

    function setRole(role) {
      currentRole = role;
      const isAdmin = role === 'admin';

      roleClienteBtn.classList.toggle('active', !isAdmin);
      roleAdminBtn.classList.toggle('active', isAdmin);

      loginUser.value = isAdmin ? 'admin@novabank.mx' : 'hola@novabank.mx';
      loginForm.action = isAdmin ? 'admin.php' : 'dashboard.php';
      loginRoleHint.textContent = isAdmin ? 'Acceso: Panel Administrador' : 'Acceso: Cuenta Cliente';
    }

    roleClienteBtn.addEventListener('click', function () {
      setRole('cliente');
    });

    roleAdminBtn.addEventListener('click', function () {
      setRole('admin');
    });

    toggleLoginPass.addEventListener('click', function () {
      const isPassword = loginPass.type === 'password';
      loginPass.type = isPassword ? 'text' : 'password';
      toggleLoginPass.innerHTML = isPassword
        ? '<i class="bi bi-eye-slash"></i>'
        : '<i class="bi bi-eye"></i>';
    });

    function enterApp() {
      const user = loginUser.value.trim().toLowerCase();
      const pass = loginPass.value.trim();

      if (!user || !pass) {
        loginAlert.classList.remove('d-none');
        loginAlert.innerHTML = '<i class="bi bi-exclamation-circle me-2"></i>Ingresa tu usuario y contraseña.';
        return;
      }

      const goAdmin = currentRole === 'admin' || user.includes('admin');
      sessionStorage.setItem('nb_role', goAdmin ? 'admin' : 'cliente');
      window.location.href = goAdmin ? 'admin.php' : 'dashboard.php';
    }

    loginForm.addEventListener('submit', function (e) {
      e.preventDefault();
      enterApp();
    });

    faceIdLoginBtn.addEventListener('click', function () {
      enterApp();
    });
  });
</script>

<?php require_once __DIR__ . '/partials/scripts.php'; ?>