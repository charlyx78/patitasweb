export async function obtenerEspecies() {
    const response = await $.ajax({
        url: "../../BusinessLogic.PatitasWeb/DTO/Response_ObtenerEspecies.php",
        method: "get",
    });

    return response.data;
}

