<?php
include_once("./Layout/header.php");
include_once("../../Common.PatitasWeb/ValidarAccesoVeterinario.php");
include_once("../../Common.PatitasWeb/ValidarVeterinarioRegistrado.php");
?>

<h3 class="fw-bolder mb-3">Nuevo medicamento</h3>

<form method="post" id="formGuardarMedicamento" class="card card-body">
    <div class="row mb-3">
        <div class="col-12">
            <label for="nombre">Nombre</label>
            <input class="form-control" name="nombre" type="text" />
        </div>
    </div>
    <div class="row mb-3">
        <div class="col-4">
            <label for="costo">Costo</label>
            <input class="form-control" name="costo" type="number" step="any" />
        </div>
        <div class="col-4">
            <label for="stock">Stock</label>
            <input class="form-control" name="stock" type="number" step="any" />
        </div>
        <div class="col-4">
            <label for="unidadMedida">Stock</label>
            <select class="form-select" name="unidadMedida" id="cbUnidadesMedida"></select>
        </div>

    </div>

    <button class="btn btn-primary w-100">Guardar</button>
</form>

<script type="module">
    import {
        obtenerUnidadesMedida
    } from "../dist/js/obtenerUnidadesMedida.js";

    $(document).ready(function() {
        bindUnidadesMedida();
    })

    async function bindUnidadesMedida() {
        const unidadesMedida = await obtenerUnidadesMedida();

        const select = $("#cbUnidadesMedida");
        select.empty();

        unidadesMedida.forEach(unidadMedida => {
            const option = document.createElement("option");
            option.value = unidadMedida.Id;
            option.textContent = unidadMedida.Nombre;
            select.append(option);
        });
    }

    $("#formGuardarMedicamento").on("submit", function(e) {
        e.preventDefault();

        var formData = $(this).serialize();

        $.ajax({
            url: "../../BusinessLogic.PatitasWeb/DTO/Response_InsertarMedicamento.php",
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
                        window.location.href = "./medicamentos.php";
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