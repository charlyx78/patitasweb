<?php

namespace BusinessLogicPatitasWeb\DTO;

require_once __DIR__ . "/Response.php";
require_once __DIR__ . '/../../vendor/autoload.php';

use DataAccessPatitasWeb\DataAccess_Mascotas;
use CommonPatitasWeb\UsuarioSesion;
use ModelsPatitasWeb\Mascota;

class Response_ObtenerMascotasPorDuenio extends Response {
    
    private DataAccess_Mascotas $_da;

    public function __construct()
    {
        $this->_da = new DataAccess_Mascotas();
    }

    public function ObtenerMascotas($idDuenio)
    {
        $mascotas = [];
        $consulta = $this->_da->obtenerMascotasPorDuenio($idDuenio);

        if (!$this->_da->isOk()) {
            $this->errorMessage = $this->_da->errorMessage;
            return;
        }

        foreach($consulta as $object) {
            $mascota = new Mascota();
            $mascota->Id = $object["Id"];
            $mascota->Nombre = $object["Nombre"];
            $mascota->Especie = $object["Especie"];
            $mascota->Raza = $object["Raza"];
            $mascota->Sexo = $object["Sexo"];
            $mascota->FechaNacimiento = $object["FechaNacimiento"];        

            array_push($mascotas, $mascota);
        }

        return $mascotas;
    }
}

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER["REQUEST_METHOD"] !== "GET") {
    http_response_code(400);
    echo json_encode(["message" => "Método no permitido"]);
    exit;
}

$usuarioSesion = UsuarioSesion::getUsuarioSesion();
$idDuenio = $usuarioSesion["Id"];

$mascotas = [];

$response = new Response_ObtenerMascotasPorDuenio();
$mascotas = $response->ObtenerMascotas($idDuenio);

if (!$response->isOK()) {
    http_response_code(500);
    echo json_encode(["message" => $response->errorMessage, "data" => []]);
    exit;
}

http_response_code(200);
echo json_encode(["message" => "Mascotas obtenidas exitosamente", "data" => $mascotas]);
exit();
