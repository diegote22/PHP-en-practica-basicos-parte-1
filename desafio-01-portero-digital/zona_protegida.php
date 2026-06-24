<?php

/**
 * zona_protegida.php
 * Página que sólo puede verse con una sesión autenticada.
 * El Portero corta el paso a cualquiera que no haya pasado por el login.
 */

declare(strict_types=1);

require __DIR__ . '/Portero.php';

$credenciales = require __DIR__ . '/config_acceso.php';
$portero = new Portero($credenciales);

// Cerrar sesión si lo piden por querystring (?salir=1).
if (isset($_GET['salir'])) {
    $portero->salir();
    header('Location: index.php');
    exit;
}

// Si no hay sesión válida, redirige al login.
$portero->exigirAcceso('index.php');

$usuario = $portero->usuarioActual();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zona protegida</title>
    <style>
        body { font-family: system-ui, sans-serif; background: #0f172a; color: #e2e8f0; display: grid; place-items: center; min-height: 100vh; margin: 0; }
        .panel { background: #1e293b; padding: 2.5rem; border-radius: 12px; text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,.4); }
        h1 { margin: 0 0 .5rem; }
        a { color: #38bdf8; }
    </style>
</head>
<body>
    <div class="panel">
        <h1>✅ Acceso concedido</h1>
        <p>Hola, <strong><?= htmlspecialchars((string) $usuario, ENT_QUOTES) ?></strong>. Estás dentro de la zona protegida.</p>
        <p><a href="zona_protegida.php?salir=1">Cerrar sesión</a></p>
    </div>
</body>
</html>
