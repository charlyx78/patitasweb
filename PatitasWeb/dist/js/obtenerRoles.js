export async function obtenerRoles() {
    const response = await $.ajax({
        url: "../../BusinessLogic.PatitasWeb/DTO/Response_ObtenerRoles.php",
        method: "get",
    });

    return response.data;
}

