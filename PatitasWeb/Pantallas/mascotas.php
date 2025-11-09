<?php
include_once("./Layout/header.php");
include_once("../../Common.PatitasWeb/ValidarAccesoDuenio.php");
?>

<link rel="stylesheet" href="../node_modules/datatables.net-dt/css/dataTables.dataTables.min.css">

<h3 class="fw-bolder">Mis mascotas</h3>
<div id="containerTable">
    <table class="display" id="tableMascotas"></table>
</div>

<script src="../node_modules/datatables.net/js/dataTables.min.js"></script>
<script src="../node_modules/datatables.net-dt/js/dataTables.dataTables.min.js"></script>

<script>
    $('#tableMascotas').DataTable({
        ajax: {
            url: '../../BusinessLogic.PatitasWeb/DTO/Response.ObtenerMascotasPorDuenio.php',
            dataSrc: "data"
        },
        columns: [{
                name: 'nombre'
            },
            {
                name: 'especie'
            },
            {
                name: 'raza'
            },
            {
                name: 'sexo'
            },
            {
                name: 'fecha_nacimiento'
            }
        ],
    })
</script>

<?php
include("./Layout/footer.php");
?>