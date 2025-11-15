export async function obtenerEspecialidades() {
    const response = await $.ajax({
        url: "../../BusinessLogic.PatitasWeb/DTO/Response_ObtenerEspecialidades.php",
        method: "get",
    });

    return response.data;
}

