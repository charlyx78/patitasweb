<?php

namespace BusinessLogicPatitasWeb\DTO;

require_once __DIR__ . '/Response.php';
require __DIR__ . '/../../vendor/autoload.php';

use DataAccessPatitasWeb\DataAccess_Mascotas;
use ModelsPatitasWeb\Mascota;
use CommonPatitasWeb\UsuarioSesion;
use DateTime;

class Response_InsertarMascota extends Response
{
    private DataAccess_Mascotas $_da;

    public function __construct()
    {
        $this->_da = new DataAccess_Mascotas();
    }

    public function InsertarMascota($mascota)
    {
        $this->_da->insertarMascota($mascota);

        if (!$this->_da->isOk()) {
            $this->errorMessage = $this->_da->errorMessage;
            return;
        }
    }
}

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(400);
    echo json_encode(["message" => "Método no permitido"]);
    exit;
}

$mascota = new Mascota();
$usuarioSesion = UsuarioSesion::getUsuarioSesion();

$mascota->Nombre = $_POST["nombre"];
$mascota->Especie = $_POST["especie"];
$mascota->Raza = $_POST["raza"];
$mascota->Sexo = $_POST["sexo"];
$mascota->FechaNacimiento = $_POST["fechaNacimiento"];
$mascota->Usuario = $usuarioSesion["Id"];

$response = new Response_InsertarMascota();
$response->InsertarMascota($mascota);

if (!$response->isOK()) {
    http_response_code(500);
    echo json_encode(["message" => $response->errorMessage]);
    exit;
}

http_response_code(200);
echo json_encode(["message" => "Mascota registrada exitosamente", "data" => $_POST]);
exit();
