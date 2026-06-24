<?php

/**
 * api_pedido.php
 * Endpoint JSON del desafío "Anotador de Combos".
 *
 * Recibe por POST un cuerpo JSON con la forma:
 *   { "items": [ { "id": "combo-clasico", "cantidad": 2 }, ... ] }
 *
 * Devuelve el resumen del pedido (líneas, cantidad total y total) en JSON.
 * El frontend (index.php) lo consume con fetch().
 */

declare(strict_types=1);

require __DIR__ . '/Pedido.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Método no permitido. Usá POST.']);
    exit;
}

$catalogo = require __DIR__ . '/catalogo_combos.php';

// Leemos el cuerpo crudo y lo decodificamos como JSON.
$cuerpo = file_get_contents('php://input') ?: '';
$datos  = json_decode($cuerpo, true);

if (!is_array($datos) || !isset($datos['items']) || !is_array($datos['items'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Cuerpo inválido. Se esperaba { "items": [...] }.']);
    exit;
}

$pedido = new Pedido($catalogo);

try {
    foreach ($datos['items'] as $item) {
        $id = (string) ($item['id'] ?? '');
        $cantidad = (int) ($item['cantidad'] ?? 1);
        $pedido->agregar($id, $cantidad);
    }
} catch (InvalidArgumentException $e) {
    http_response_code(422);
    echo json_encode(['error' => $e->getMessage()]);
    exit;
}

echo json_encode([
    'ok' => true,
    'pedido' => $pedido->aResumen(),
], JSON_UNESCAPED_UNICODE);
