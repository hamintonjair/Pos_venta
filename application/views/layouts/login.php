<?php
  $CI =& get_instance();
  $cfgPos = $CI->db->limit(1)->get('configuracion')->row();
  $nombreNegocio = (!empty($cfgPos) && !empty($cfgPos->nombre)) ? $cfgPos->nombre : 'Efi-Conta POS Clásico';
  $logoPos = '';
  if (!empty($cfgPos) && !empty($cfgPos->logo)) {
    if (strpos($cfgPos->logo, 'data:image/') === 0) {
      $logoPos = $cfgPos->logo;
    } else {
      $logoPos = base_url() . 'assets/img/' . $cfgPos->logo;
    }
  }
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <title>Iniciar Sesión | POS Venta Clásico</title>
  <link rel="shortcut icon" href="<?php echo base_url(); ?>favicon.ico">
  <link href="<?php echo base_url(); ?>assets/css/styles.css" rel="stylesheet" />
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/libreria/sweetalert2/dist/sweetalert2.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    * { box-sizing: border-box; }
    body.pos-login-body {
      margin: 0;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
      background: radial-gradient(circle at 12% 18%, rgba(148, 163, 184, 0.2), transparent 45%),
                  radial-gradient(circle at 88% 82%, rgba(71, 85, 105, 0.25), transparent 45%),
                  linear-gradient(135deg, #111315 0%, #232629 55%, #36393b 100%);
      color: #1f2937;
    }
    .pos-stage {
      flex: 1 0 auto;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 28px 16px;
    }
    .pos-shell {
      width: 100%;
      max-width: 900px;
      background: #ffffff;
      border-radius: 20px;
      overflow: hidden;
      box-shadow: 0 25px 60px rgba(0, 0, 0, 0.48);
      display: grid;
      grid-template-columns: 1.05fr 1fr;
    }
    .pos-brand-panel {
      background: linear-gradient(160deg, #141618 0%, #26292c 60%, #36393b 100%);
      color: #ffffff;
      padding: 40px 36px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }
    .pos-logo-wrap {
      background: #ffffff;
      border-radius: 14px;
      padding: 12px 18px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      max-width: 210px;
      min-height: 62px;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.28);
      margin-bottom: 24px;
    }
    .pos-logo-wrap img {
      max-height: 52px;
      max-width: 100%;
      object-fit: contain;
      display: block;
    }
    .pos-pill {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      background: rgba(255, 255, 255, 0.12);
      border: 1px solid rgba(255, 255, 255, 0.22);
      border-radius: 999px;
      padding: 5px 12px;
      font-size: 11px;
      font-weight: 700;
      letter-spacing: 0.4px;
      text-transform: uppercase;
      margin-bottom: 14px;
      width: fit-content;
    }
    .pos-brand-panel h1 {
      font-size: 26px;
      font-weight: 800;
      line-height: 1.2;
      margin: 0 0 10px;
      color: #ffffff;
    }
    .pos-brand-panel p.lead-desc {
      font-size: 13.5px;
      line-height: 1.6;
      color: rgba(226, 232, 240, 0.88);
      margin: 0 0 24px;
    }
    .pos-features {
      list-style: none;
      padding: 0;
      margin: 0;
      display: flex;
      flex-direction: column;
      gap: 12px;
    }
    .pos-features li {
      display: flex;
      align-items: center;
      gap: 10px;
      font-size: 13px;
      color: #e2e8f0;
    }
    .pos-feat-icon {
      width: 32px;
      height: 32px;
      border-radius: 10px;
      background: rgba(255, 255, 255, 0.12);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      color: #cbd5e1;
      flex-shrink: 0;
    }
    .pos-form-panel {
      padding: 40px 36px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      background: #ffffff;
    }
    .pos-form-panel h2 {
      font-size: 22px;
      font-weight: 800;
      color: #111827;
      margin: 0 0 4px;
    }
    .pos-form-panel .sub {
      font-size: 13px;
      color: #64748b;
      margin-bottom: 24px;
    }
    .pos-label {
      font-size: 12.5px;
      font-weight: 600;
      color: #334155;
      margin-bottom: 6px;
      display: block;
    }
    .pos-form-panel .form-control {
      height: 44px;
      border-radius: 10px;
      border: 1px solid #cbd5e1;
      font-size: 14px;
      color: #111827;
    }
    .pos-form-panel .form-control:focus {
      border-color: #36393b;
      box-shadow: 0 0 0 3px rgba(54, 57, 59, 0.15);
    }
    .input-group .form-control {
      border-top-right-radius: 0;
      border-bottom-right-radius: 0;
    }
    .input-group-append .btn,
    .input-group-append .input-group-text {
      border-top-right-radius: 10px !important;
      border-bottom-right-radius: 10px !important;
      border-color: #cbd5e1;
      background: #f8fafc;
      color: #475569;
    }
    .pos-demo-hint {
      background: #f1f5f9;
      border: 1px solid #cbd5e1;
      border-radius: 10px;
      padding: 9px 12px;
      font-size: 12px;
      color: #1e293b;
      margin: 14px 0;
      text-align: center;
    }
    .btn-pos-submit {
      height: 45px;
      border-radius: 10px;
      background: linear-gradient(135deg, #232629, #36393b);
      border: none;
      color: #ffffff;
      font-weight: 700;
      font-size: 14.5px;
      box-shadow: 0 10px 20px rgba(35, 38, 41, 0.28);
      transition: transform 0.15s ease, box-shadow 0.15s ease;
    }
    .btn-pos-submit:hover {
      transform: translateY(-1px);
      background: linear-gradient(135deg, #111315, #232629);
      color: #ffffff;
      box-shadow: 0 12px 24px rgba(17, 19, 21, 0.36);
    }
    .pos-footer {
      flex-shrink: 0;
      text-align: center;
      padding: 14px 16px 18px;
      font-size: 12.5px;
      color: rgba(241, 245, 249, 0.9);
      background: rgba(17, 19, 21, 0.45);
      border-top: 1px solid rgba(255, 255, 255, 0.1);
    }
    .pos-footer a {
      color: #ffffff;
      text-decoration: underline;
      font-weight: 700;
    }
    @media (max-width: 768px) {
      .pos-shell { grid-template-columns: 1fr; max-width: 450px; }
      .pos-brand-panel { padding: 26px 24px; }
      .pos-features { display: none; }
      .pos-form-panel { padding: 28px 24px; }
    }
  </style>
</head>
<body class="pos-login-body">
  <main class="pos-stage">
    <div class="pos-shell">
      <div class="pos-brand-panel">
        <div>
          <div class="pos-logo-wrap">
            <?php if ($logoPos !== '') { ?>
              <img src="<?php echo htmlspecialchars($logoPos, ENT_QUOTES, 'UTF-8'); ?>" alt="Logo">
            <?php } else { ?>
              <span style="font-size:18px;font-weight:800;color:#36393b;"><i class="fas fa-cash-register mr-2"></i>POS Clásico</span>
            <?php } ?>
          </div>
          <div class="pos-pill"><i class="fas fa-store"></i> Punto de Venta Clásico V1.0</div>
          <h1><?php echo htmlspecialchars($nombreNegocio, ENT_QUOTES, 'UTF-8'); ?></h1>
          <p class="lead-desc">
            Sistema ágil y confiable de punto de venta, control de inventario, compras y caja diaria.
          </p>
        </div>

        <ul class="pos-features">
          <li>
            <span class="pos-feat-icon"><i class="fas fa-shopping-cart"></i></span>
            <span>Facturación rápida con descuentos automáticos y stock visible</span>
          </li>
          <li>
            <span class="pos-feat-icon"><i class="fas fa-cash-register"></i></span>
            <span>Control de apertura y cierre de caja con historial de arqueos</span>
          </li>
          <li>
            <span class="pos-feat-icon"><i class="fas fa-file-pdf"></i></span>
            <span>Comprobantes PDF, gestión de clientes, compras y usuarios</span>
          </li>
        </ul>
      </div>

      <div class="pos-form-panel">
        <h2>Iniciar Sesión</h2>
        <p class="sub">Ingresa tus credenciales para acceder al panel POS Clásico.</p>

        <form id="frmLogin" name="frmLogin" autocomplete="off">
          <div class="form-group">
            <label class="pos-label" for="usuario">Usuario <span class="text-danger">*</span></label>
            <div class="input-group">
              <input class="form-control" id="usuario" name="usuario" type="text" placeholder="Ingresar usuario" value="admin" required autofocus />
              <div class="input-group-append">
                <div class="input-group-text"><i class="fas fa-user"></i></div>
              </div>
            </div>
          </div>

          <div class="form-group">
            <label class="pos-label" for="clave">Contraseña <span class="text-danger">*</span></label>
            <div class="input-group">
              <input class="form-control" id="clave" name="clave" type="password" placeholder="Ingrese contraseña" value="admin" required />
              <div class="input-group-append">
                <button class="btn btn-outline-secondary" type="button" id="btnTogglePass" title="Mostrar/ocultar contraseña">
                  <i class="fas fa-eye" id="iconTogglePass"></i>
                </button>
              </div>
            </div>
          </div>

          <div class="pos-demo-hint">
            <strong><i class="fas fa-key mr-1"></i>Demo Admin:</strong> Usuario <code>admin</code> &middot; Contraseña <code>admin</code>
          </div>

          <div class="alert alert-danger text-center d-none py-2 small" id="alerta" role="alert"></div>

          <button class="btn btn-pos-submit btn-block mt-2" type="submit">
            <i class="fas fa-sign-in-alt mr-2"></i>Iniciar Sesión
          </button>
        </form>
      </div>
    </div>
  </main>

  <footer class="pos-footer">
    Copyright &copy; <?php echo date("Y"); ?> Todos los derechos reservados &bull;
    <a href="https://dev-jojama.onrender.com/" target="_blank" rel="noopener noreferrer">Developer Jojama — Visite mi página web</a>
  </footer>

  <script type="text/javascript" src="<?php echo base_url(); ?>assets/Admin/js/jquery-3.3.1.min.js"></script>
  <script src="<?php echo base_url(); ?>assets/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
  <script src="<?php echo base_url(); ?>assets/js/scripts.js"></script>
  <script type="text/javascript" src="<?php echo base_url(); ?>assets/libreria/sweetalert2/dist/sweetalert2.min.js"></script>
  <script src="<?php echo base_url(); ?>assets/Admin/js/funcion_login.js"></script>
  <script>
    (function() {
      var btn = document.getElementById('btnTogglePass');
      if (!btn) return;
      btn.addEventListener('click', function() {
        var inp = document.getElementById('clave');
        var ico = document.getElementById('iconTogglePass');
        if (!inp) return;
        if (inp.type === 'password') {
          inp.type = 'text';
          if (ico) { ico.classList.remove('fa-eye'); ico.classList.add('fa-eye-slash'); }
        } else {
          inp.type = 'password';
          if (ico) { ico.classList.remove('fa-eye-slash'); ico.classList.add('fa-eye'); }
        }
      });
    })();
  </script>
</body>
</html>
