<?php

namespace CommonPatitasWeb;

require_once __DIR__ . '/Constants.php';

if($usuarioSesion["Rol"] != Constants::$NOMBRE_ROL_VETERINARIO) {
    header("location: home.php");
}