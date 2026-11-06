<?php
session_start();
if (isset($_SESSION['uid'])) {
    header('Location: index.php');
    exit;
}

require __DIR__ . '/conexion.php';

function e(?string $texto): string {
    return htmlspecialchars($texto ?? '', ENT_QUOTES, 'UTF-8');
}

$nombre = $correo = '';
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $correo = mb_strtolower(trim($_POST['correo'] ?? ''));
    $clave  = $_POST['clave']  ?? '';
    $clave2 = $_POST['clave2'] ?? '';

    if ($nombre === '' || mb_strlen($nombre) > 80) {
        $errores['nombre'] = 'Escribe tu nombre (máximo 80 caracteres).';
    }
    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $errores['correo'] = 'Escribe un correo válido.';
    }
    if (mb_strlen($clave) < 8) {
        $errores['clave'] = 'La contraseña debe tener al menos 8 caracteres.';
    } elseif ($clave !== $clave2) {
        $errores['clave2'] = 'Las contraseñas no coinciden.';
    }

    if (empty($errores)) {
        $hash = password_hash($clave, PASSWORD_DEFAULT);
        try {
            $stmt = $mysqli->prepare('INSERT INTO usuarios (nombre, correo, clave_hash) VALUES (?, ?, ?)');
            $stmt->bind_param('sss', $nombre, $correo, $hash);
            $stmt->execute();
            header('Location: login.php?registrado=1');
            exit;
        } catch (mysqli_sql_exception $ex) {
            if ($ex->getCode() === 1062) {
                $errores['correo'] = 'Ese correo ya tiene una cuenta.';
            } else {
                $errores['general'] = 'No se pudo crear la cuenta. Intenta de nuevo.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>AgendaWeb — Crear cuenta</title>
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
      <h1 class="page__title">Crear cuenta</h1>
      <p class="page__subtitle">Regístrate para empezar a organizar tus eventos</p>
    </div>

    <?php if (!empty($errores['general'])): ?>
      <div style="background:#FEF2F2;color:#B91C1C;border:1px solid #FECACA;padding:14px;border-radius:12px;margin-bottom:20px;max-width:480px;margin-inline:auto;">
        <?= e($errores['general']) ?>
      </div>
    <?php endif; ?>

    <form class="card form-card" method="post" action="" style="max-width:480px;margin-inline:auto;">

      <div class="form-group">
        <label for="nombre" class="required">Nombre</label>
        <input type="text" id="nombre" name="nombre" maxlength="80"
               value="<?= e($nombre) ?>" required>
        <?php if (isset($errores['nombre'])): ?>
          <p class="hint" style="color:#B91C1C;"><?= e($errores['nombre']) ?></p>
        <?php endif; ?>
      </div>

      <div class="form-group">
        <label for="correo" class="required">Correo</label>
        <input type="email" id="correo" name="correo"
               value="<?= e($correo) ?>" required>
        <?php if (isset($errores['correo'])): ?>
          <p class="hint" style="color:#B91C1C;"><?= e($errores['correo']) ?></p>
        <?php endif; ?>
      </div>

      <div class="form-group">
        <label for="clave" class="required">Contraseña</label>
        <input type="password" id="clave" name="clave" minlength="8"
               autocomplete="new-password" required>
        <?php if (isset($errores['clave'])): ?>
          <p class="hint" style="color:#B91C1C;"><?= e($errores['clave']) ?></p>
        <?php endif; ?>
      </div>

      <div class="form-group">
        <label for="clave2" class="required">Repite la contraseña</label>
        <input type="password" id="clave2" name="clave2" minlength="8"
               autocomplete="new-password" required>
        <?php if (isset($errores['clave2'])): ?>
          <p class="hint" style="color:#B91C1C;"><?= e($errores['clave2']) ?></p>
        <?php endif; ?>
      </div>

      <div class="form-actions">
        <button type="submit" class="btn btn-primary">Crear cuenta</button>
      </div>

      <p style="text-align:center;margin-top:18px;">
        <a href="login.php">Ya tengo cuenta</a>
      </p>
    </form>
  </main>

</body>
</html>