<?php
include_once("./Layout/header.php");
include_once("../../Common.PatitasWeb/ValidarVeterinarioRegistrado.php");
include_once("../../Common.PatitasWeb/ValidarAccesoVeterinario.php");
?>

<link rel="stylesheet" href="../node_modules/datatables.net-dt/css/dataTables.dataTables.min.css">

<h3 class="fw-bolder mb-3">Dashboard</h3>

<div class="row">
    <div class="col-6">
        <div class="card card-body bg-primary" style="height: 300px;">
            <div class="d-flex flex-column justify-content-end align-items-end h-100">
                <h5 class="text-light">Total de servicios:</h5>
                <h1 id="totalServicios" class="mb-0 text-light"><h1>

            </div>
        </div>
    </div>
    <div class="col-6">
        <div class="card card-body bg-primary" style="height: 300px;">
            <div class="d-flex flex-column justify-content-end align-items-end h-100">
                <h5 class="text-light">Total de ventas de medicamentos:</h5>
                <h1 id="totalVentas" class="mb-0 text-light"></h1>
                
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(async function() {
        const response = await $.ajax({
            url: "../../BusinessLogic.PatitasWeb/DTO/Response_ObtenerResumenVentasPorVeterinario.php",
            method: "get"
        });

        const data = response.data;
        const totalServicios = data.filter(x => x.tipo === "SERVICIO");
        const totalVentas = data.filter(x => x.tipo === "VENTA");

        $("#totalServicios").text(`$${totalServicios[0].total}`);
        $("#totalVentas").text(`$${totalVentas[0].total}`);

    });
</script>

<?php
include("./Layout/footer.php");
?>