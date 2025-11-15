<?php
include_once("./Layout/header.php");
include_once("../../Common.PatitasWeb/ValidarAccesoDuenio.php");
?>

<h3 class="fw-bolder mb-3">Agenda una consulta</h3>

<form method="post" id="formAgendaConsulta" class="card card-body">
    <div class="row mb-3">
        <div class="col-12">
            <label for="motivo">Motivo</label>
            <textarea class="form-control" name="motivo"></textarea>
        </div>
    </div>
    <div class="row mb-3">
        <div class="col-12">
            <label for="mascota">Mascota</label>
            <select name="mascota" id="cbMascotas" class="form-select"></select>
        </div>
    </div>
    <div class="row mb-3">
        <div class="col-12">
            <label for="servicios">Servicio</label>
            <select name="servicio" id="cbServicios" class="form-select"></select>
        </div>
    </div>
    <div class="row mb-3">
        <div class="col-12">
            <label for="veterinario">Veterinario</label>
            <select name="veterinario" id="cbVeterinarios" class="form-select"></select>
        </div>
    </div>
    <div class="row mb-4">
        <div class="col-6">
            <label for="fecha">Fecha</label>
            <input name="fecha" id="txtFecha" class="form-control" type="date" />
        </div>
        <div class="col-6">
            <label for="hora">Hora</label>
            <select name="hora" id="cbHorarios" class="form-select" disabled></select>
        </div>
    </div>

    <button class="btn btn-primary w-100">Agendar Consulta</button>
</form>

<script type="module">
    import {
        obtenerServicios,
        obtenerMascotasPorDuenio,
        obtenerVeterinarios,
        obtenerHorariosPorVeterinario
    } from "../dist/js/getter.js";

    $(document).ready(function() {
        bindServicios();
        bindMascotas();
        bindVeterinarios();
    })

    async function bindServicios() {
        const servicios = await obtenerServicios();

        const select = $("#cbServicios");
        select.empty();

        servicios.forEach(servicio => {
            const option = document.createElement("option");
            option.value = servicio.Id;
            option.textContent = `${servicio.Nombre} - $${servicio.Costo}`;
            select.append(option);
        });
    }

    async function bindMascotas() {
        const mascotas = await obtenerMascotasPorDuenio();

        const select = $("#cbMascotas");
        select.empty();

        mascotas.forEach(mascota => {
            const option = document.createElement("option");
            option.value = mascota.Id;
            option.textContent = mascota.Nombre;
            select.append(option);
        });
    }

    async function bindVeterinarios() {
        const veterinarios = await obtenerVeterinarios();

        const select = $("#cbVeterinarios");
        select.empty();

        veterinarios.forEach(veterinario => {
            const option = document.createElement("option");
            option.value = veterinario.IdVeterinario;
            option.textContent = `${veterinario.Nombre} ${veterinario.ApellidoPaterno}`;
            select.append(option);
        });
    }

    async function bindHorariosVeterinario(fecha, idVeterinario) {
        const horarios = await obtenerHorariosPorVeterinario(fecha, idVeterinario);

        const select = $("#cbHorarios");
        select.empty();

        horarios.forEach(horario => {
            const option = document.createElement("option");
            option.value = `${horario.Hora}:00`;
            option.textContent = `${horario.Hora}:00`;
            select.append(option);
        });
    }

    $("#txtFecha").on("blur", function(e) {
        var select = $(this);

        $("#cbHorarios").prop('disabled', false);

        var veterinarioSeleccionado = select.val();
        var fecha = $("#txtFecha").val();

        if (veterinarioSeleccionado != "" && fecha != "") {
            bindHorariosVeterinario(fecha, veterinarioSeleccionado);
        }
    })

    $("#formAgendaConsulta").on("submit", function(e) {
        e.preventDefault();

        var formData = $(this).serialize();

        $.ajax({
            url: "../../BusinessLogic.PatitasWeb/DTO/Response_InsertarConsulta.php",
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
                        window.location.href = "./home.php";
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