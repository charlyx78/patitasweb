<?php 
include_once ("./Layout/header.php");
include_once("../../Common.PatitasWeb/ValidarVeterinarioRegistrado.php");
include_once("../../Common.PatitasWeb/ValidarAccesoVeterinario.php");
?>

<link rel="stylesheet" href="../node_modules/datatables.net-dt/css/dataTables.dataTables.min.css">

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bolder">Mis consultas</h3>    
</div>
<div id="containerTable">
    <table class="display" id="tableConsultas"></table>
</div>

<script src="../node_modules/datatables.net/js/dataTables.min.js"></script>
<script src="../node_modules/datatables.net-dt/js/dataTables.dataTables.min.js"></script>

<script>
    $(document).ready(function() {
        var dataTable = $('#tableConsultas').DataTable({
            ajax: {
                url: '../../BusinessLogic.PatitasWeb/DTO/Response_ObtenerConsultasPorVeterinario.php',
                type: "GET",
                dataSrc: 'data'
            },
            columns: [{
                    width: '10%',
                    render: function(data, type, row) {
                        return `<a class="btn btn-primary w-100 btn-eliminar" href="diagnostico-veterinario.php?consulta=${row.Id}">Diagnóstico</a>`
                    }
                },
                {
                    data: 'Motivo',
                    title: 'Motivo'
                },
                {
                    data: 'Servicio',
                    title: 'Servicio'
                },
                {
                    data: 'CostoServicio',
                    title: 'Costo de Servicio'
                },
                {
                    data: 'Fecha',
                    title: 'Fecha'
                },
                {
                    data: 'Hora',
                    title: 'Hora'
                },
                {
                    data: 'Mascota',
                    title: 'Mascota'
                },
                {
                    data: 'Especie',
                    title: 'Especie'
                },
                {
                    data: 'NombreDuenio',
                    title: 'Dueño'
                },
                {
                    data: 'NombreVeterinario',
                    title: 'Veterinario'
                }
            ],
            responsive: true,
            language: {
                url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json'
            }
        });
    });
</script>

<?php
include("./Layout/footer.php");
?>