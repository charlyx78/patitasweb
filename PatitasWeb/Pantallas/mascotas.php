<?php
include_once("./Layout/header.php");
?>

<link rel="stylesheet" href="../node_modules/datatables.net-dt/css/dataTables.dataTables.min.css">

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bolder">Mis mascotas</h3>
    <a href="nueva-mascota.php" class="btn btn-primary">Nueva Mascota</a>
</div>
<div id="containerTable">
    <table class="display" id="tableMascotas"></table>
</div>

<script src="../node_modules/datatables.net/js/dataTables.min.js"></script>
<script src="../node_modules/datatables.net-dt/js/dataTables.dataTables.min.js"></script>

<script>
    $(document).ready(function() {
        var dataTable = $('#tableMascotas').DataTable({
            ajax: {
                url: '../../BusinessLogic.PatitasWeb/DTO/Response_ObtenerMascotasPorDuenio.php',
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
                    data: 'Especie',
                    title: 'Especie'
                },
                {
                    data: 'Raza',
                    title: 'Raza'
                },
                {
                    data: 'Sexo',
                    title: 'Sexo'
                },
                {
                    data: 'FechaNacimiento',
                    title: 'Fecha de Nacimiento'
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