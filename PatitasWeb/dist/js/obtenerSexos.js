export async function obtenerSexos() {
    const response = await $.ajax({
        url: "../../BusinessLogic.PatitasWeb/DTO/Response_ObtenerSexos.php",
        method: "get",
    });

    return response.data;
}

