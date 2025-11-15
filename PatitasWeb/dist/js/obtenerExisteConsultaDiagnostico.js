export async function obtenerExisteConsultaDiagnostico(idConsulta) {
    const response = await $.ajax({
        url: `../../BusinessLogic.PatitasWeb/DTO/Response_ObtenerExisteConsultaDiagnostico.php?consulta=${idConsulta}`,
        method: "get"
    });

    return response.data;
}

