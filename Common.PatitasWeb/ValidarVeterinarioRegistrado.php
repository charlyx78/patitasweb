<?php

namespace CommonPatitasWeb;

require_once __DIR__ . '/Constants.php';

if($usuarioSesion["Rol"] == Constants::$NOMBRE_ROL_VETERINARIO && empty($veterinarioSesion)) {
    header("location: registrar-veterinario.php");
}