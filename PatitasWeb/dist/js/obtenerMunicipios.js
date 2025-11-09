export async function obtenerMunicipios() {
    const response = await $.ajax({
        url: "../../BusinessLogic.PatitasWeb/DTO/Response_ObtenerMunicipios.php",
        method: "get",
    });

    return response.data;
}

