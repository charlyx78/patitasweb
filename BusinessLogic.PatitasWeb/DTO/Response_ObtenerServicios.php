<?php

namespace BusinessLogicPatitasWeb\DTO;

require_once __DIR__ . '/../../vendor/autoload.php';

use DataAccessPatitasWeb\DataAccess_Consultas;

class Response_ObtenerServicios extends Response {
    
    private DataAccess_Consultas $_da;
    public $servicios = [];
    
    public function __construct()
    {
        $this->_da = new DataAccess_Consultas();
    }

    public function ObtenerServicios()
    {
        $this->servicios = $this->_da->obtenerServicios();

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

$response = new Response_ObtenerServicios();
$response->ObtenerServicios();

if (!$response->isOK()) {
    http_response_code(500);
    echo json_encode(["message" => $response->errorMessage, "data" => []]);
    exit;
}

http_response_code(200);
echo json_encode(["message" => "Servicios obtenidos exitosamente", "data" => $response->servicios]);

exit;
