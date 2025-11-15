<?php

if($usuarioSesion == null && 
(basename($_SERVER['PHP_SELF']) != "login.php" && basename($_SERVER['PHP_SELF']) != "signup.php")) {
    header("location: login.php");
}