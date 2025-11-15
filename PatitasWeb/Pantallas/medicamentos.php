<?php
include_once("./Layout/header.php");
include_once("../../Common.PatitasWeb/ValidarAccesoVeterinario.php");
include_once("../../Common.PatitasWeb/ValidarVeterinarioRegistrado.php");
?>

<link rel="stylesheet" href="../node_modules/datatables.net-dt/css/dataTables.dataTables.min.css">

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bolder">Medicamentos</h3>
    <a href="nuevo-medicamento.php" class="btn btn-primary">Nuevo Medicamento</a>
</div>
<div id="containerTable">
    <table class="display" id="tableMedicamentos"></table>
</div>

<script src="../node_modules/datatables.net/js/dataTables.min.js"></script>
<script src="../node_modules/datatables.net-dt/js/dataTables.dataTables.min.js"></script>

<script>
    $(document).ready(function() {
        var dataTable = $('#tableMedicamentos').DataTable({
            ajax: {
                url: '../../BusinessLogic.PatitasWeb/DTO/Response_ObtenerMedicamentos.php',
                type: "GET",
                dataSrc: 'data'
            },
            columns: [{
                    width: '10%',
                    render: function(data, type, row) {
                        return `<button class="btn btn-danger w-100 btn-eliminar" data-id="${row.Id}">Eliminar</button>`
                    }
                },
                {
                    data: 'Nombre',
                    title: 'Nombre'
                },
                {
                    data: 'Costo',
                    title: 'Costo'
                },
                {
                    data: 'Stock',
                    title: 'Stock'
                },
                {
                    data: 'UnidadMedida',
                    title: 'UnidadMedida'
                }
            ],
            responsive: true,
            language: {
                url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json'
            },
            initComplete: function() {
                $('.btn-eliminar').off('click').on('click', function(e) {
                    var id = $(this).data('id');
                    $.ajax({
                        url: '../../BusinessLogic.PatitasWeb/DTO/Response_EliminarMascota.php',
                        type: "POST",
                        data: {
                            "IdMascota": id
                        },
                        success: function(response) {
                            Swal.fire({
                                icon: 'success',
                                text: 'Mascota eliminada exitosamente',
                                allowOutsideClick: false,
                            }).then(function(result) {
                                if (result.isConfirmed) {
                                    dataTable.ajax.reload();
                                }
                            })
                        }
                    })
                });
            }
        });

    });
</script>

<?php
include("./Layout/footer.php");
?>