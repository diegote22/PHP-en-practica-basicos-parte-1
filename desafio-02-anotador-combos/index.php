<?php

/**
 * index.php
 * Frontend del desafío "Anotador de Combos".
 * Muestra el catálogo y arma el pedido en el navegador. Cada vez que
 * cambia la selección, pide el resumen al backend con fetch() a
 * api_pedido.php y lo renderiza sin recargar la página.
 */

declare(strict_types=1);

$catalogo = require __DIR__ . '/catalogo_combos.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Anotador de Combos</title>
    <style>
        body { font-family: system-ui, sans-serif; background: #0f172a; color: #e2e8f0; margin: 0; padding: 2rem; }
        h1 { font-size: 1.4rem; }
        .grid { display: grid; gap: 1rem; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); margin-bottom: 2rem; }
        .card { background: #1e293b; padding: 1rem; border-radius: 12px; }
        .card h2 { font-size: 1rem; margin: 0 0 .25rem; }
        .card p { font-size: .8rem; color: #94a3b8; min-height: 2.4em; }
        .precio { font-weight: 700; color: #38bdf8; }
        .card label { display: flex; align-items: center; gap: .5rem; margin-top: .75rem; font-size: .85rem; }
        .card input { width: 60px; padding: .35rem; border-radius: 6px; border: 1px solid #334155; background: #0f172a; color: #e2e8f0; }
        table { width: 100%; border-collapse: collapse; background: #1e293b; border-radius: 12px; overflow: hidden; }
        th, td { padding: .6rem .8rem; text-align: left; font-size: .9rem; border-bottom: 1px solid #334155; }
        tfoot td { font-weight: 700; }
        .vacio { color: #64748b; }
    </style>
</head>
<body>
    <h1>🍔 Anotador de Combos</h1>

    <div class="grid">
        <?php foreach ($catalogo as $id => $combo): ?>
            <div class="card">
                <h2><?= htmlspecialchars($combo['nombre'], ENT_QUOTES) ?></h2>
                <p><?= htmlspecialchars($combo['detalle'], ENT_QUOTES) ?></p>
                <span class="precio">$<?= number_format($combo['precio'], 0, ',', '.') ?></span>
                <label>
                    Cantidad
                    <input
                        type="number"
                        min="0"
                        value="0"
                        data-id="<?= htmlspecialchars($id, ENT_QUOTES) ?>"
                        class="cant">
                </label>
            </div>
        <?php endforeach; ?>
    </div>

    <table>
        <thead>
            <tr><th>Combo</th><th>Cantidad</th><th>Subtotal</th></tr>
        </thead>
        <tbody id="detalle">
            <tr><td colspan="3" class="vacio">Todavía no agregaste combos.</td></tr>
        </tbody>
        <tfoot>
            <tr><td colspan="2">Total</td><td id="total">$0</td></tr>
        </tfoot>
    </table>

    <script>
        const inputs = document.querySelectorAll('.cant');
        const detalle = document.getElementById('detalle');
        const totalCell = document.getElementById('total');

        const formato = (n) => '$' + n.toLocaleString('es-AR');

        async function actualizar() {
            const items = [...inputs]
                .map((el) => ({ id: el.dataset.id, cantidad: parseInt(el.value, 10) || 0 }))
                .filter((item) => item.cantidad > 0);

            if (items.length === 0) {
                detalle.innerHTML = '<tr><td colspan="3" class="vacio">Todavía no agregaste combos.</td></tr>';
                totalCell.textContent = '$0';
                return;
            }

            const resp = await fetch('api_pedido.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ items }),
            });

            const data = await resp.json();

            if (!data.ok) {
                detalle.innerHTML = `<tr><td colspan="3" class="vacio">${data.error ?? 'Error'}</td></tr>`;
                return;
            }

            detalle.innerHTML = data.pedido.lineas
                .map((l) => `<tr><td>${l.nombre}</td><td>${l.cantidad}</td><td>${formato(l.subtotal)}</td></tr>`)
                .join('');
            totalCell.textContent = formato(data.pedido.total);
        }

        inputs.forEach((el) => el.addEventListener('input', actualizar));
    </script>
</body>
</html>
