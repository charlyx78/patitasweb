export async function obtenerRazas() {
    const response = await $.ajax({
        url: "../../BusinessLogic.PatitasWeb/DTO/Response_ObtenerRazas.php",
        method: "get",
    });

    return response.data;
}

