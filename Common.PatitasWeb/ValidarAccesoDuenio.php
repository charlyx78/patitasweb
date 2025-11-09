<?php

if($usuarioSesion == null) {
    header("location: login.php");
}

if($usuarioSesion->EsVeterinario == true) {
    header("location: login.php");
}