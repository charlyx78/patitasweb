export async function obtenerServicios() {
    const response = await $.ajax({
        url: "../../BusinessLogic.PatitasWeb/DTO/Response_ObtenerServicios.php",
        method: "get",
    });

    return response.data;
}

