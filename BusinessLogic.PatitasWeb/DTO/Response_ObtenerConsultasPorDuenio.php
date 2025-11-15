<?php

namespace BusinessLogicPatitasWeb\DTO;

require_once __DIR__ . "/Response.php";
require_once __DIR__ . '/../../vendor/autoload.php';

use BusinessLogicPatitasWeb\Models\ConsultaView;
use DataAccessPatitasWeb\DataAccess_Consultas;
use CommonPatitasWeb\UsuarioSesion;

class Response_ObtenerConsultasPorDuenio extends Response {
    
    private DataAccess_Consultas $_da;
    public $consultas = [];

    public function __construct()
    {
        $this->_da = new DataAccess_Consultas();
    }

    public function ObtenerConsultasPorDuenio($idDuenio)
    {
        $consulta = $this->_da->ObtenerConsultasPorDuenio($idDuenio);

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

$usuarioSesion = UsuarioSesion::getUsuarioSesion();
$idDuenio = $usuarioSesion["Id"];

$response = new Response_ObtenerConsultasPorDuenio();
$response->ObtenerConsultasPorDuenio($idDuenio);

if (!$response->isOK()) {
    http_response_code(500);
    echo json_encode(["message" => $response->errorMessage, "data" => []]);
    exit;
}

http_response_code(200);
echo json_encode(["message" => "Consultas obtenidas exitosamente", "data" => $response->consultas]);
exit();
