export async function obtenerUnidadesMedida() {
    const response = await $.ajax({
        url: "../../BusinessLogic.PatitasWeb/DTO/Response_ObtenerUnidadesMedida.php",
        method: "get",
    });

    return response.data;
}

