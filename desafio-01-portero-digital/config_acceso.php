<?php

/**
 * config_acceso.php
 * Almacén simple de credenciales para el desafío "Portero Digital".
 *
 * En un proyecto real esto vendría de una base de datos. Acá usamos un
 * arreglo en memoria con contraseñas ya hasheadas con password_hash()
 * para demostrar el flujo seguro de verificación.
 *
 * El hash de cada usuario corresponde a la contraseña indicada en el
 * comentario. Fueron generados con:
 *   echo password_hash('clave', PASSWORD_DEFAULT);
 */

declare(strict_types=1);

return [
    // usuario => hash de la contraseña
    // admin / bitmed2026
    'admin' => '$2y$10$/d.QZRgOD08AzS0YX0piX.6yqPhuQCs8VhxvkB.YuLyfdnG5qwqtm',

    // diego / sanmartin
    'diego' => '$2y$10$XkzKLHsrgDRBDMg3pVHgFew0DiBG2TGw88Jh2l5z73sCGgtiEmT4C',
];
