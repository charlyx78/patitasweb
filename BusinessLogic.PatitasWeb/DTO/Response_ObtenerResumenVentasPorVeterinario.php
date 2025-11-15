<?php

namespace BusinessLogicPatitasWeb\DTO;

require_once __DIR__ . '/../../vendor/autoload.php';

use BusinessLogicPatitasWeb\Models\ResumenVentaView;
use DataAccessPatitasWeb\DataAccess_Ventas;
use CommonPatitasWeb\VeterinarioSesion;

class Response_ObtenerResumenVentasPorVeterinario extends Response {
    
    private DataAccess_Ventas $_da;
    public $resumenVista = [];
    
    public function __construct()
    {
        $this->_da = new DataAccess_Ventas();
    }

    public function ObtenerResumenVentasPorVeterinario($idVeterinario)
    {
        $consulta = $this->_da->obtenerResumenVentasPorVeterinario($idVeterinario);

        foreach($consulta as $object) {
            $resumen = new ResumenVentaView();
            $resumen->total = $object["total"];
            $resumen->tipo = $object["tipo"];
            $resumen->veterinario = $object["veterinario"];
            
            array_push($this->resumenVista, $resumen);
        }

        if (!$this->_da->isOk()) {
            $this->errorMessage = $this->_da->errorMessage;
            return;
        }

        return $this->resumenVista;
    }
}

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER["REQUEST_METHOD"] !== "GET") {
    http_response_code(400);
    echo json_encode(["message" => "Método no permitido"]);
    exit;
}

$resumenVista = [];

$veterinarioSesion = VeterinarioSesion::getVeterinarioSesion();
$veterinarioSesion = $veterinarioSesion[0]["Id"];

$response = new Response_ObtenerResumenVentasPorVeterinario();
$response->ObtenerResumenVentasPorVeterinario($veterinarioSesion);

if (!$response->isOK()) {
    http_response_code(500);
    echo json_encode(["message" => $response->errorMessage, "data" => []]);
    exit;
}

http_response_code(200);
echo json_encode(["message" => "Resumen obtenido exitosamente", "data" => $response->resumenVista]);

exit;
