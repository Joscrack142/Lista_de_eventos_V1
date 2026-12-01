<?php
session_start();
if (isset($_SESSION['uid'])) {
    header('Location: index.php');
    exit;
}

require __DIR__ . 'conexion.php';

function e(?string $texto): string {
    return htmlspecialchars($texto ?? '', ENT_QUOTES, 'UTF-8');
}

$correo = '';
$error  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo = mb_strtolower(trim($_POST['correo'] ?? ''));
    $clave  = $_POST['clave'] ?? '';

    $stmt = $mysqli->prepare('SELECT id, nombre, clave_hash FROM usuarios WHERE correo = ?');
    $stmt->bind_param('s', $correo);
    $stmt->execute();
    $usuario = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($usuario && password_verify($clave, $usuario['clave_hash'])) {
        session_regenerate_id(true);
        $_SESSION['uid']    = (int) $usuario['id'];
        $_SESSION['nombre'] = $usuario['nombre'];
        header('Location: index.php');
        exit;
    }

    $error = 'Correo o contraseña incorrectos.';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>AgendaWeb — Iniciar sesión</title>
  <link rel="icon" href="favicon.svg" type="image/svg+xml">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Outfit:wght@500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/estilos.css">
  <link rel="stylesheet" href="css/formulario.css">
</head>
<body class="layout">

  <header class="site-header">
    <div class="site-header__inner">
      <a href="login.php" class="logo">Agenda<span>Web</span></a>
    </div>
  </header>

  <main class="contenedor">
    <div class="page__header" style="margin-bottom: 28px; text-align:center;">
      <h1 class="page__title">Iniciar sesión</h1>
      <p class="page__subtitle">Accede a tu agenda personal</p>
    </div>

    <?php if (isset($_GET['registrado'])): ?>
      <div class="alert alert--ok" style="max-width:480px;margin:0 auto 20px;">
        ✅ Cuenta creada. Ya puedes iniciar sesión.
      </div>
    <?php endif; ?>

    <?php if (isset($_GET['salio'])): ?>
      <div class="alert alert--ok" style="max-width:480px;margin:0 auto 20px;">
        Cerraste sesión. ¡Hasta pronto!
      </div>
    <?php endif; ?>

    <?php if ($error): ?>
      <div style="background:#FEF2F2;color:#B91C1C;border:1px solid #FECACA;padding:14px;border-radius:12px;margin:0 auto 20px;max-width:480px;">
        <?= e($error) ?>
      </div>
    <?php endif; ?>

    <form class="card form-card" method="post" action="" style="max-width:480px;margin-inline:auto;">

      <div class="form-group">
        <label for="correo" class="required">Correo</label>
        <input type="email" id="correo" name="correo"
               value="<?= e($correo) ?>" required>
      </div>

      <div class="form-group">
        <label for="clave" class="required">Contraseña</label>
        <input type="password" id="clave" name="clave"
               autocomplete="current-password" required>
      </div>

      <div class="form-actions">
        <button type="submit" class="btn btn-primary">Entrar</button>
      </div>

      <p style="text-align:center;margin-top:18px;">
        <a href="registro.php">Crear cuenta</a>
      </p>
    </form>
  </main>

</body>
</html>