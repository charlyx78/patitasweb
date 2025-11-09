<?php

namespace CommonPatitasWeb;

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

class UsuarioSesion {
    public static function getUsuarioSesion() {
        if(isset($_SESSION["usuarioSesion"])) {
            return unserialize($_SESSION['usuarioSesion']);
        }
        return null;
    }
}