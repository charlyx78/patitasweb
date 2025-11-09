<?php

namespace BusinessLogicPatitasWeb\DTO;

require_once __DIR__ . '/../../vendor/autoload.php';

use DataAccessPatitasWeb\DataAccess_Usuarios;

class Response_ObtenerMunicipios extends Response {
    
    private DataAccess_Usuarios $_da;
    public $municipios = [];
    
    public function __construct()
    {
        $this->_da = new DataAccess_Usuarios();
    }

    public function ObtenerMunicipios()
    {
        $this->municipios = $this->_da->obtenerMunicipios();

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

$response = new Response_ObtenerMunicipios();
$response->ObtenerMunicipios();

if (!$response->isOK()) {
    http_response_code(500);
    echo json_encode(["message" => $response->errorMessage, "data" => []]);
    exit;
}

http_response_code(200);
echo json_encode(["message" => "Municipios obtenidos exitosamente", "data" => $response->municipios]);

exit;
