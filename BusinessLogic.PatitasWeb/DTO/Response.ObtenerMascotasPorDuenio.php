<?php

require_once("Response.php");
require_once("../../DataAccess.PatitasWeb/DataAccess.php");
require_once("../../DataAccess.PatitasWeb/DataAccess.Mascotas.php");
require_once("../../Models.PatitasWeb/Mascota.php");
require_once("../../Common.PatitasWeb/UsuarioSesion.php");

class ResponseObtenerMascotasPorDuenio extends Response {
    
    private DataAccess_Mascotas $_da;

    public $mascotas = [];

    public function __construct()
    {
        $this->_da = new DataAccess_Mascotas();
    }

    public function ObtenerMascotas($idDuenio)
    {
        $this->mascotas = $this->_da->obtenerMascotasPorDuenio($idDuenio);

        if (!$this->_da->isOk()) {
            $this->errorMessage = $this->_da->errorMessage;
            return;
        }
    }
}

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER["REQUEST_METHOD"] !== "GET") {
    http_response_code(400);
    echo json_encode(["message" => "Método no permitido"]);
    exit;
}

$usuarioSesion = UsuarioSesion::getUsuarioSesion();
$idDuenio = $usuarioSesion->IdUsuario;


$response = new ResponseObtenerMascotasPorDuenio();
$response->ObtenerMascotas($idDuenio);

if (!$response->isOK()) {
    http_response_code(500);
    echo json_encode(["message" => $response->errorMessage, "data" => []]);
    exit;
}

http_response_code(200);
echo json_encode(["message" => "Mascotas obtenidas exitosamente", "data" => $response->mascotas]);
exit();
