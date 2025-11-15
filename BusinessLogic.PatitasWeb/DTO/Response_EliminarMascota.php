<?php

namespace BusinessLogicPatitasWeb\DTO;

require_once __DIR__ . '/Response.php';
require __DIR__ . '/../../vendor/autoload.php';

use DataAccessPatitasWeb\DataAccess_Mascotas;

class Response_EliminarMascota extends Response
{
    private DataAccess_Mascotas $_da;

    public function __construct()
    {
        $this->_da = new DataAccess_Mascotas();
    }

    public function EliminarMascota($idMascota)
    {
        $this->_da->eliminarMascota($idMascota);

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

$idMascota = $_POST["IdMascota"];

$response = new Response_EliminarMascota();
$response->EliminarMascota($idMascota);

if (!$response->isOK()) {
    http_response_code(500);
    echo json_encode(["message" => $response->errorMessage]);
    exit;
}

http_response_code(200);
echo json_encode(["message" => "Mascota eliminada exitosamente"]);
exit();
