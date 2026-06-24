<?php

/**
 * index.php
 * Pantalla de login del desafío "Portero Digital".
 * Procesa el formulario y, si las credenciales son válidas, manda
 * al usuario a la zona protegida.
 */

declare(strict_types=1);

require __DIR__ . '/Portero.php';

$credenciales = require __DIR__ . '/config_acceso.php';
$portero = new Portero($credenciales);

// Si ya está logueado, no tiene sentido mostrar el login otra vez.
if ($portero->estaAutenticado()) {
    header('Location: zona_protegida.php');
    exit;
}

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario  = (string) ($_POST['usuario'] ?? '');
    $password = (string) ($_POST['password'] ?? '');

    if ($portero->ingresar($usuario, $password)) {
        header('Location: zona_protegida.php');
        exit;
    }

    $error = 'Usuario o contraseña incorrectos.';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portero Digital — Acceso</title>
    <style>
        body { font-family: system-ui, sans-serif; background: #0f172a; color: #e2e8f0; display: grid; place-items: center; min-height: 100vh; margin: 0; }
        form { background: #1e293b; padding: 2rem; border-radius: 12px; width: 320px; box-shadow: 0 10px 30px rgba(0,0,0,.4); }
        h1 { font-size: 1.25rem; margin: 0 0 1.5rem; }
        label { display: block; font-size: .85rem; margin-bottom: .25rem; color: #94a3b8; }
        input { width: 100%; padding: .6rem; margin-bottom: 1rem; border: 1px solid #334155; border-radius: 8px; background: #0f172a; color: #e2e8f0; box-sizing: border-box; }
        button { width: 100%; padding: .7rem; border: 0; border-radius: 8px; background: #38bdf8; color: #0f172a; font-weight: 600; cursor: pointer; }
        .error { background: #7f1d1d; color: #fecaca; padding: .6rem; border-radius: 8px; font-size: .85rem; margin-bottom: 1rem; }
    </style>
</head>
<body>
    <form method="post" action="index.php">
        <h1>🔐 Portero Digital</h1>
        <?php if ($error !== null): ?>
            <div class="error"><?= htmlspecialchars($error, ENT_QUOTES) ?></div>
        <?php endif; ?>
        <label for="usuario">Usuario</label>
        <input id="usuario" name="usuario" type="text" autocomplete="username" required autofocus>
        <label for="password">Contraseña</label>
        <input id="password" name="password" type="password" autocomplete="current-password" required>
        <button type="submit">Ingresar</button>
    </form>
</body>
</html>
