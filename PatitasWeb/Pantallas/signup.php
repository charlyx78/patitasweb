<?php

include_once(__DIR__ . "/Layout/header.php");
// include_once(__DIR__ . "/../../Common.PatitasWeb/ValidarAccesoGeneral.php");

?>

<h3 class="fw-bold">Registro de usuario</h3>

<form method="post" id="formSignup" class="card card-body">
    <div class="row mb-3">
        <div class="col-4">
            <label for="nombre">Nombre</label>
            <input class="form-control" name="nombre" type="text" />
        </div>
        <div class="col-4">
            <label for="apellidoPaterno">Apellido Paterno</label>
            <input class="form-control" name="apellidoPaterno" type="text" />
        </div>
        <div class="col-4">
            <label for="apellidoMaterno">Apellido Materno</label>
            <input class="form-control" name="apellidoMaterno" type="text" />
        </div>
    </div>
    <div class="row mb-3">
        <div class="col-6">
            <label for="correo">Correo</label>
            <input class="form-control" name="correo" type="email" />
        </div>
        <div class="col-6">
            <label for="telefono">Teléfono</label>
            <input class="form-control" name="telefono" type="tel" />
        </div>
    </div>
    <div class="row mb-3">
        <div class="col-4">
            <label for="municipio">Municipio</label>
            <select name="municipio" id="cbMunicipios" class="form-select"></select>
        </div>
        <div class="col-4">
            <label for="colonia">Colonia</label>
            <select name="colonia" class="form-select"></select>
        </div>
        <div class="col-4">
            <label for="calle">Calle</label>
            <input class="form-control" name="calle" type="text" />
        </div>
    </div>
    <div class="row mb-4">
        <div class="col-6">
            <label for="contrasenia">Contraseña</label>
            <input class="form-control" name="contrasenia" type="password" />
        </div>
        <div class="col-6">
            <label for="confirmarContrasenia">Confirmar contraseña</label>
            <input class="form-control" name="confirmarContrasenia" type="password" />
        </div>
    </div>

    <div class="mb-3">
        <button class="btn btn-primary w-100">Registrarse</button>
    </div>
    <p class="text-center">¿Ya tienes una cuenta? <a href="./login.php">Inicia sesión</a></p>
</form>

<script type="module">
    import {
        obtenerMunicipios
    } from "../dist/js/obtenerMunicipios.js";

    $(document).ready(function() {
        bindMunicipios();

    })

    async function bindMunicipios() {
        const municipios = await obtenerMunicipios();

        const select = $("#cbMunicipios");
        select.empty();

        municipios.forEach(municipio => {
            const option = document.createElement("option");
            option.value = municipio.Id;
            option.textContent = municipio.Nombre;
            select.append(option);
        });
    }

    $("#formSignup").on("submit", function(e) {
        e.preventDefault();

        var formData = $(this).serialize();

        $.ajax({
            url: "../../BusinessLogic.PatitasWeb/DTO/ResponseInsertarUsuario.php",
            method: "post",
            data: formData,
            success: function(response) {
                console.log(response)
                var responseMesssage = response.message;

                Swal.fire({
                    icon: 'success',
                    text: responseMesssage,
                    allowOutsideClick: false,
                }).then(function(result) {
                    if (result.isConfirmed) {
                        window.location.href = "./login.php";
                    }
                })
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