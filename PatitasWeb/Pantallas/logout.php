<?php 
include_once ("./Layout/header.php");

if($usuarioSesion != null) {
    session_destroy();
    header("location: login.php");
}
?>

<?php
include("./Layout/footer.php");
?>