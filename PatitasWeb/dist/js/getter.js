export async function obtenerEspecialidades() {
    const response = await $.ajax({
        url: "../../BusinessLogic.PatitasWeb/DTO/Response_ObtenerEspecialidades.php",
        method: "get",
    });

    return response.data;
}

export async function obtenerEspecies() {
    const response = await $.ajax({
        url: "../../BusinessLogic.PatitasWeb/DTO/Response_ObtenerEspecies.php",
        method: "get",
    });

    return response.data;
}

export async function obtenerMunicipios() {
    const response = await $.ajax({
        url: "../../BusinessLogic.PatitasWeb/DTO/Response_ObtenerMunicipios.php",
        method: "get",
    });

    return response.data;
}

export async function obtenerRazas() {
    const response = await $.ajax({
        url: "../../BusinessLogic.PatitasWeb/DTO/Response_ObtenerRazas.php",
        method: "get",
    });

    return response.data;
}

export async function obtenerRoles() {
    const response = await $.ajax({
        url: "../../BusinessLogic.PatitasWeb/DTO/Response_ObtenerRoles.php",
        method: "get",
    });

    return response.data;
}

export async function obtenerServicios() {
    const response = await $.ajax({
        url: "../../BusinessLogic.PatitasWeb/DTO/Response_ObtenerServicios.php",
        method: "get",
    });

    return response.data;
}

export async function obtenerSexos() {
    const response = await $.ajax({
        url: "../../BusinessLogic.PatitasWeb/DTO/Response_ObtenerSexos.php",
        method: "get",
    });

    return response.data;
}

export async function obtenerUnidadesMedida() {
    const response = await $.ajax({
        url: "../../BusinessLogic.PatitasWeb/DTO/Response_ObtenerUnidadesMedida.php",
        method: "get",
    });

    return response.data;
}

export async function obtenerMascotasPorDuenio() {
    const response = await $.ajax({
        url: "../../BusinessLogic.PatitasWeb/DTO/Response_ObtenerMascotasPorDuenio.php",
        method: "get"
    });

    return response.data;
}

export async function obtenerVeterinarios() {
    const response = await $.ajax({
        url: "../../BusinessLogic.PatitasWeb/DTO/Response_ObtenerVeterinarios.php",
        method: "get"
    });

    return response.data;
}

export async function obtenerHorariosPorVeterinario(fecha, idVeterinario) {
    const response = await $.ajax({
        url: "../../BusinessLogic.PatitasWeb/DTO/Response_ObtenerHorariosPorVeterinario.php",
        method: "post", 
        data: {
            fecha: fecha,
            veterinario: idVeterinario
        }
    });

    return response.data;
}

