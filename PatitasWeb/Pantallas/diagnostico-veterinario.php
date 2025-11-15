<?php
include_once("./Layout/header.php");
include_once("../../Common.PatitasWeb/ValidarAccesoVeterinario.php");
include_once("../../Common.PatitasWeb/ValidarVeterinarioRegistrado.php");
?>

<link rel="stylesheet" href="../node_modules/datatables.net-dt/css/dataTables.dataTables.min.css">
<link rel="stylesheet" href="../node_modules/datatables.net-select-dt/css/select.dataTables.min.css">

<style>
    .select-info {
        display: none;
    }
</style>


<h3 class="fw-bolder mb-3">Diagnóstico</h3>

<nav class="mb-4">
    <div class="nav nav-tabs" id="nav-tab" role="tablist">
        <button class="nav-link active" id="nav-diagnostico-tab" data-bs-toggle="tab" data-bs-target="#nav-diagnostico" type="button" role="tab" aria-controls="nav-diagnostico" aria-selected="true">Diagnóstico</button>
        <button class="nav-link" id="nav-medicamentos-tab" data-bs-toggle="tab" data-bs-target="#nav-medicamentos" type="button" role="tab" aria-controls="nav-medicamentos" aria-selected="false" disabled>Medicamentos Prescritos</button>
    </div>
</nav>
<div class="tab-content" id="nav-tabContent">
    <div class="tab-pane fade show active" id="nav-diagnostico" role="tabpanel" aria-labelledby="nav-diagnostico-tab" tabindex="0">
        <form method="post" id="formGuardarDiagnostico" class="card card-body mb-3">
            <input type="text" name="diagnostico" id="txtDiagnostico" hidden>
            <div class="row mb-3">
                <div class="col-12">
                    <label for="peso">Peso</label>
                    <input class="form-control" name="peso" type="number" id="txtPeso" />
                </div>
            </div>
            <div class="row mb-4">
                <div class="col-12">
                    <label for="comentarios">Comentarios</label>
                    <textarea name="comentarios" class="form-control" id="txtComentarios"></textarea>
                </div>
            </div>
            <button class="btn btn-primary w-100" id="btnGuardarDiagnostico">Guardar</button>
        </form>
    </div>
    <div class="tab-pane fade" id="nav-medicamentos" role="tabpanel" aria-labelledby="nav-medicamentos-tab" tabindex="0">
        <div class="col-12">
            <div id="containerTable">
                <table class="display" id="tableMedicamentos"></table>
                <button class="btn btn-primary w-100 mt-3" id="btnGuardarMedicamentos">Guardar</button>
            </div>
        </div>
    </div>
</div>

<script src="../node_modules/datatables.net/js/dataTables.min.js"></script>
<script src="../node_modules/datatables.net-dt/js/dataTables.dataTables.min.js"></script>
<script src="../node_modules/datatables.net-select/js/dataTables.select.min.js"></script>

<script type="module">
    import {
        obtenerExisteConsultaDiagnostico
    } from "../dist/js/obtenerExisteConsultaDiagnostico.js";

    $(document).ready(async function() {
        const urlParams = new URLSearchParams(window.location.search);
        let idConsulta = await urlParams.get('consulta');

        if (await obtenerExisteConsultaDiagnostico(idConsulta) == true) {
            $("#nav-medicamentos-tab").prop('disabled', false);

            $("#nav-medicamentos-tab").on("click", function() {
                bindMedicamentos();
            })

            $("#btnGuardarDiagnostico").hide();
            //lenar campos
            obtenerDiagnosticoPorConsulta(idConsulta);
        }

        $("#formGuardarDiagnostico").on("submit", function(e) {
            e.preventDefault();

            var formData = $(this).serialize();
            formData += "&consulta=" + encodeURIComponent(idConsulta);

            $.ajax({
                url: "../../BusinessLogic.PatitasWeb/DTO/Response_InsertarDiagnostico.php",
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
                            window.location.reload();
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
        });

        $("#btnGuardarMedicamentos").on("click", function() {
            var medicamentos = obtenerMedicamentosSeleccionados();

            $.ajax({
                url: "../../BusinessLogic.PatitasWeb/DTO/Response_InsertarVenta.php",
                method: "post",
                data: {
                    medicamentos: JSON.stringify(medicamentos),
                    diagnostico: $("#txtDiagnostico").val()
                },
                success: function(response) {
                    var responseMesssage = response.message;

                    Swal.fire({
                        icon: 'success',
                        text: responseMesssage,
                        allowOutsideClick: false,
                    }).then(function(result) {
                        if (result.isConfirmed) {
                            window.location.reload();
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
    });

    function obtenerMedicamentosSeleccionados() {
        var medicamentosSeleccionados = [];

        $('#tableMedicamentos').DataTable().rows({
            selected: true
        }).every(function(rowIdx, tableLoop, rowLoop) {
            var rowData = this.data();
            var rowNode = this.node();

            const input = $(rowNode).find('td').eq(3).find('input');
            const cantidadSolicitada = input.val();
            const costo = rowData.Costo;
            const cantidadStock = rowData.Stock;

            if (cantidadSolicitada <= 0 || cantidadSolicitada > cantidadStock) {
                Swal.fire({
                    icon: 'error',
                    text: `El medicamento ${rowData.Nombre} está seleccionado pero no se definió una cantidad solicitada válida.`,
                });
                return;
            }

            var medicamentoSolicitado = {
                id: rowData.Id,
                cantidad: cantidadSolicitada,
                total: cantidadSolicitada * costo
            };

            medicamentosSeleccionados.push(medicamentoSolicitado);
        });

        return medicamentosSeleccionados;
    }

    function bindMedicamentos() {
        const tableElement = $('#tableMedicamentos');

        if ($.fn.DataTable.isDataTable(tableElement.DataTable())) {
            tableElement.DataTable().destroy();
        }

        var dataTable = tableElement.DataTable({
            ajax: {
                url: '../../BusinessLogic.PatitasWeb/DTO/Response_ObtenerMedicamentos.php',
                type: "GET",
                dataSrc: 'data'
            },
            columns: [{
                    data: null,
                    defaultContent: '',
                    className: 'select-checkbox',
                    orderable: false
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
                    title: 'Stock',
                    render: function(data, type, row) {
                        return `<div class="d-flex align-items-center gap-2">
                            <input class="form-control w-25" type="text" data-id="${row.Id}" />
                            <p class="mb-0">/</p>
                            <p class="mb-0">${row.Stock}</p>
                        </div>`
                    }
                },
                {
                    data: 'UnidadMedida',
                    title: 'Unidad de Medida'
                }
            ],
            select: {
                style: 'multi'
            },
            responsive: true,
            language: {
                url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json'
            },
            initComplete: function() {}
        });

    }

    function obtenerDiagnosticoPorConsulta(idConsulta) {
        $.ajax({
            url: "../../BusinessLogic.PatitasWeb/DTO/Response_ObtenerDiagnosticoPorConsulta.php",
            method: "post",
            data: {
                idConsulta: idConsulta
            },
            success: function(response) {
                var responseData = response.data;

                $("#txtPeso").val(responseData.Peso);
                $("#txtComentarios").val(responseData.Comentarios);
                $("#txtDiagnostico").val(responseData.Id);
            },
            error: function(error) {
                var errorMessage = error.responseJSON.message;
                Swal.fire({
                    icon: "error",
                    text: errorMessage
                });
            }
        })
    }
</script>

<?php
include("./Layout/footer.php");
?>