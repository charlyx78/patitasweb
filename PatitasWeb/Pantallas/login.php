<?php

include_once(__DIR__ . "/Layout/header.php");

if ($usuarioSesion != null) {
    header("location: home.php");
}
?>

<h3 class="fw-bold text-center">Inicio de sesión</h3>

<form method="post" id="formLogin" class="card card-body w-50 my-0 mx-auto">
    <div class="mb-3">
        <label for="correo">Usuario</label>
        <input class="form-control" name="correo" type="text" />
    </div>
    <div class="mb-4">
        <label for="contrasenia">Contraseña</label>
        <input class="form-control" name="contrasenia" type="password" />
    </div>
    <div class="mb-3">
        <button class="btn btn-primary w-100">Iniciar sesión</button>
    </div>
    <p class="text-center">¿Aún no tienes una cuenta? <a href="./signup.php">Regístrate</a></p>
</form>


<script>
    $("#formLogin").on("submit", function(e) {
        e.preventDefault();

        var formData = $(this).serialize();

        $.ajax({
            url: "../../BusinessLogic.PatitasWeb/DTO/Response_Login.php",
            method: "post",
            data: formData,
            success: function(response) {
                window.location.href = "./home.php";
            },
            error: function(error) {
                var errorMessage = error.responseJSON.message;
                Swal.fire({
                    icon: "error",
                    text: errorMessage
                });
            }
        })
    })
</script>

<?php
include("./Layout/footer.php");
?>