<?php

namespace BusinessLogicPatitasWeb\DTO;

require_once __DIR__ . '/../../vendor/autoload.php';

use DataAccessPatitasWeb\DataAccess_Usuarios;

class Response_ObtenerSexos extends Response {
    
    private DataAccess_Usuarios $_da;
    public $sexos = [];
    
    public function __construct()
    {
        $this->_da = new DataAccess_Usuarios();
    }

    public function ObtenerSexos()
    {
        $this->sexos = $this->_da->obtenerSexos();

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

$response = new Response_ObtenerSexos();
$response->ObtenerSexos();

if (!$response->isOK()) {
    http_response_code(500);
    echo json_encode(["message" => $response->errorMessage, "data" => []]);
    exit;
}

http_response_code(200);
echo json_encode(["message" => "Sexos obtenidos exitosamente", "data" => $response->sexos]);

exit;
