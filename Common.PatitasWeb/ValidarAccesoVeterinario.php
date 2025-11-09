<?php

if($usuarioSesion == null) {
    header("location: login.php");
}

if($usuarioSesion->EsVeterinario == false) {
    header("location: login.php");
}