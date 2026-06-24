<?php

/**
 * Portero.php
 * Clase responsable de validar credenciales y gobernar el acceso
 * a las zonas protegidas usando la sesión de PHP.
 */

declare(strict_types=1);

final class Portero
{
    /**
     * @param array<string, string> $credenciales mapa usuario => hash
     */
    public function __construct(private array $credenciales)
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    /**
     * Intenta autenticar a un usuario. Devuelve true si las credenciales
     * son válidas y deja la sesión marcada como autenticada.
     */
    public function ingresar(string $usuario, string $password): bool
    {
        $usuario = trim($usuario);

        if (!isset($this->credenciales[$usuario])) {
            // Igual ejecutamos un hash dummy para no filtrar por tiempo
            // si el usuario existe o no.
            password_verify($password, '$2y$10$invalidinvalidinvalidinvalidinvalidinvalidinv');
            return false;
        }

        if (!password_verify($password, $this->credenciales[$usuario])) {
            return false;
        }

        session_regenerate_id(true);
        $_SESSION['usuario'] = $usuario;
        $_SESSION['ingreso'] = time();

        return true;
    }

    public function estaAutenticado(): bool
    {
        return isset($_SESSION['usuario']);
    }

    public function usuarioActual(): ?string
    {
        return $_SESSION['usuario'] ?? null;
    }

    /**
     * Corta el paso: si no hay sesión válida, redirige al login.
     */
    public function exigirAcceso(string $destinoLogin = 'index.php'): void
    {
        if (!$this->estaAutenticado()) {
            header('Location: ' . $destinoLogin);
            exit;
        }
    }

    public function salir(): void
    {
        $_SESSION = [];
        session_destroy();
    }
}
