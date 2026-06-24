<?php

/**
 * Pedido.php
 * Modela un pedido: acumula combos a partir de un catálogo y calcula
 * cantidades, subtotales y total. Toda la lógica de negocio vive acá,
 * separada de la capa HTTP (api_pedido.php).
 */

declare(strict_types=1);

final class Pedido
{
    /**
     * Items del pedido: idCombo => cantidad
     *
     * @var array<string, int>
     */
    private array $items = [];

    /**
     * @param array<string, array{nombre: string, detalle: string, precio: int}> $catalogo
     */
    public function __construct(private array $catalogo)
    {
    }

    /**
     * Agrega una cantidad de un combo al pedido.
     *
     * @throws InvalidArgumentException si el combo no existe o la cantidad es inválida.
     */
    public function agregar(string $idCombo, int $cantidad = 1): void
    {
        if (!isset($this->catalogo[$idCombo])) {
            throw new InvalidArgumentException("El combo '{$idCombo}' no existe en el catálogo.");
        }

        if ($cantidad < 1) {
            throw new InvalidArgumentException('La cantidad debe ser al menos 1.');
        }

        $this->items[$idCombo] = ($this->items[$idCombo] ?? 0) + $cantidad;
    }

    /**
     * Devuelve el desglose del pedido con subtotales por línea.
     *
     * @return list<array{id: string, nombre: string, precio: int, cantidad: int, subtotal: int}>
     */
    public function lineas(): array
    {
        $lineas = [];

        foreach ($this->items as $idCombo => $cantidad) {
            $combo = $this->catalogo[$idCombo];
            $lineas[] = [
                'id' => $idCombo,
                'nombre' => $combo['nombre'],
                'precio' => $combo['precio'],
                'cantidad' => $cantidad,
                'subtotal' => $combo['precio'] * $cantidad,
            ];
        }

        return $lineas;
    }

    public function cantidadTotal(): int
    {
        return array_sum($this->items);
    }

    public function total(): int
    {
        $total = 0;
        foreach ($this->lineas() as $linea) {
            $total += $linea['subtotal'];
        }

        return $total;
    }

    /**
     * Representación lista para serializar a JSON.
     *
     * @return array{lineas: list<array<string, mixed>>, cantidad_total: int, total: int}
     */
    public function aResumen(): array
    {
        return [
            'lineas' => $this->lineas(),
            'cantidad_total' => $this->cantidadTotal(),
            'total' => $this->total(),
        ];
    }
}
