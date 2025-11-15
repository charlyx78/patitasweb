<?php

namespace CommonPatitasWeb;

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

class VeterinarioSesion {
    public static function getVeterinarioSesion() {
        if(isset($_SESSION["veterinarioSesion"])) {
            return unserialize($_SESSION['veterinarioSesion']);
        }
        return null;
    }
}