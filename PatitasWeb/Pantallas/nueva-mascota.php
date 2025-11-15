<?php
include_once("./Layout/header.php");
?>

<h3 class="fw-bolder mb-3">Nueva mascota</h3>

<form method="post" id="formGuardarMascota" class="card card-body">
    <div class="row mb-3">
        <div class="col-4">
            <label for="nombre">Nombre</label>
            <input class="form-control" name="nombre" type="text" />
        </div>
        <div class="col-4">
            <label for="especie">Especie</label>
            <select name="especie" id="cbEspecies" class="form-select"></select>
        </div>
        <div class="col-4">
            <label for="raza">Raza</label>
            <select name="raza" id="cbRazas" class="form-select"></select>
        </div>
    </div>
    <div class="row mb-4">
        <div class="col-4">
            <label for="sexo">Sexo</label>
            <select name="sexo" id="cbSexos" class="form-select"></select>
        </div>
        <div class="col-4">
            <label for="fechaNacimiento">Fecha de nacimiento</label>
            <input name="fechaNacimiento" type="date" class="form-control" />
        </div>
    </div>

    <button class="btn btn-primary w-100">Guardar</button>
</form>

<script type="module">
    import {
        obtenerEspecies
    } from "../dist/js/obtenerEspecies.js";
    import {
        obtenerRazas
    } from "../dist/js/obtenerRazas.js";

    import {
        obtenerSexos
    } from "../dist/js/obtenerSexos.js";

    $(document).ready(function() {
        bindEspecies();
        bindRazas();
        bindSexos();
    })

    async function bindEspecies() {
        const especies = await obtenerEspecies();

        const select = $("#cbEspecies");
        select.empty();

        especies.forEach(especie => {
            const option = document.createElement("option");
            option.value = especie.Id;
            option.textContent = especie.Nombre;
            select.append(option);
        });
    }

    async function bindRazas() {
        const razas = await obtenerRazas();

        const select = $("#cbRazas");
        select.empty();

        razas.forEach(raza => {
            const option = document.createElement("option");
            option.value = raza.Id;
            option.textContent = raza.Nombre;
            select.append(option);
        });
    }

    async function bindSexos() {
        const sexos = await obtenerSexos();

        const select = $("#cbSexos");
        select.empty();

        sexos.forEach(sexo => {
            const option = document.createElement("option");
            option.value = sexo.Id;
            option.textContent = sexo.Nombre;
            select.append(option);
        });
    }

    $("#formGuardarMascota").on("submit", function(e) {
        e.preventDefault();

        var formData = $(this).serialize();

        $.ajax({
            url: "../../BusinessLogic.PatitasWeb/DTO/Response_InsertarMascota.php",
            method: "post",
            data: formData,
            success: function(response) {
                var responseMesssage = response.message;

                Swal.fire({
                    icon: 'success',
                    text: responseMesssage,
                    allowOutsideClick: false,
                }).then(function(result) {
                    if (result.isConfirmed) {
                        window.location.href = "./mascotas.php";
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