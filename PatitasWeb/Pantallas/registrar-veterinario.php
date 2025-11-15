<?php
include_once("./Layout/header.php");
?>

<h3 class="fw-bolder">Registro de veterinario</h3>

<form method="post" id="formRegistrarVeterinario" class="card card-body">
    <div class="mb-3">
        <label for="especialidad">Especialidad</label>
        <select id="cbEspecialidades" name="especialidad" class="form-select"></select>
    </div>
    <div class="mb-4">
        <label for="cedulaProfesional">Cédula profesional</label>
        <input class="form-control" name="cedulaProfesional" type="text" />
    </div>

    <div class="mb-3">
        <button class="btn btn-primary w-100">Registrar</button>
    </div>
</form>

<script type="module">
    import {
        obtenerEspecialidades
    } from "../dist/js/obtenerEspecialidades.js";

    $(document).ready(function() {
        bindEspecialidades();
    })

    async function bindEspecialidades() {
        const especialidades = await obtenerEspecialidades();

        const select = $("#cbEspecialidades");
        select.empty();

        especialidades.forEach(especialidad => {
            const option = document.createElement("option");
            option.value = especialidad.Id;
            option.textContent = especialidad.Nombre;
            select.append(option);
        });
    }

    $("#formRegistrarVeterinario").on("submit", function(e) {
        e.preventDefault();

        var formData = $(this).serialize();

        $.ajax({
            url: "../../BusinessLogic.PatitasWeb/DTO/Response_InsertarVeterinario.php",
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