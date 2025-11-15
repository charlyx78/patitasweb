<?php

namespace BusinessLogicPatitasWeb\DTO;

require_once __DIR__ . '/Response.php';
require __DIR__ . '/../../vendor/autoload.php';

use DataAccessPatitasWeb\DataAccess_Consultas;
use ModelsPatitasWeb\Consulta;

class Response_InsertarConsulta extends Response
{
    private DataAccess_Consultas $_da;

    public function __construct()
    {
        $this->_da = new DataAccess_Consultas();
    }

    public function InsertarConsulta(Consulta $consulta)
    {
        $this->_da->insertarConsulta($consulta);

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

$consulta = new Consulta();

$consulta->Motivo = $_POST["motivo"];
$consulta->Mascota = $_POST["mascota"];
$consulta->Servicio = $_POST["servicio"];
$consulta->Fecha = $_POST["fecha"];
$consulta->Hora = $_POST["hora"];
$consulta->Veterinario = $_POST["veterinario"];


$response = new Response_InsertarConsulta();
$response->InsertarConsulta($consulta);

if (!$response->isOK()) {
    http_response_code(500);
    echo json_encode(["message" => $response->errorMessage]);
    exit;
}

http_response_code(200);
echo json_encode(["message" => "Consulta registrada exitosamente."]);
exit;
