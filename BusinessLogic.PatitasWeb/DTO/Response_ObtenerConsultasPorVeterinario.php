<?php

namespace BusinessLogicPatitasWeb\DTO;

require_once __DIR__ . "/Response.php";
require_once __DIR__ . '/../../vendor/autoload.php';

use BusinessLogicPatitasWeb\Models\ConsultaView;
use DataAccessPatitasWeb\DataAccess_Consultas;
use CommonPatitasWeb\VeterinarioSesion;

class Response_ObtenerConsultasPorVeterinario extends Response {
    
    private DataAccess_Consultas $_da;
    public $consultas = [];

    public function __construct()
    {
        $this->_da = new DataAccess_Consultas();
    }

    public function ObtenerConsultasPorVeterinario($idVeterinario)
    {
        $consulta = $this->_da->obtenerConsultasPorVeterinario($idVeterinario);

        if (!$this->_da->isOk()) {
            $this->errorMessage = $this->_da->errorMessage;
            return;
        }

        foreach($consulta as $object) {
            $consultaView = new ConsultaView();
            $consultaView->Id = $object["Id"];
            $consultaView->Motivo = $object["Motivo"];
            $consultaView->Servicio = $object["Servicio"];
            $consultaView->CostoServicio= $object["CostoServicio"];
            $consultaView->Fecha= $object["Fecha"];
            $consultaView->Hora = $object["Hora"];
            $consultaView->Mascota= $object["Mascota"];
            $consultaView->Especie = $object["Especie"];
            $consultaView->IdDuenio = $object["IdDuenio"];
            $consultaView->NombreDuenio = $object["NombreDuenio"];
            $consultaView->IdVeterinario = $object["IdVeterinario"];
            $consultaView->NombreVeterinario = $object["NombreVeterinario"];

            array_push($this->consultas, $consultaView);
        }

        return $this->consultas;
    }
}

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER["REQUEST_METHOD"] !== "GET") {
    http_response_code(400);
    echo json_encode(["message" => "Método no permitido"]);
    exit;
}

$veterinarioSesion = VeterinarioSesion::getVeterinarioSesion();
$veterinarioSesion = $veterinarioSesion[0]["Id"];

$response = new Response_ObtenerConsultasPorVeterinario();
$response->ObtenerConsultasPorVeterinario($veterinarioSesion);

if (!$response->isOK()) {
    http_response_code(500);
    echo json_encode(["message" => $response->errorMessage, "data" => []]);
    exit;
}

http_response_code(200);
echo json_encode(["message" => "Consultas obtenidas exitosamente", "data" => $response->consultas]);
exit();
