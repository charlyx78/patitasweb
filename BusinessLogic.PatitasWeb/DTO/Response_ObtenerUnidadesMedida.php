<?php

namespace BusinessLogicPatitasWeb\DTO;

require_once __DIR__ . '/../../vendor/autoload.php';

use DataAccessPatitasWeb\DataAccess_Medicamentos;

class Response_ObtenerUnidadesMedida extends Response {
    
    private DataAccess_Medicamentos $_da;
    public $unidadesMedida = [];
    
    public function __construct()
    {
        $this->_da = new DataAccess_Medicamentos();
    }

    public function ObtenerUnidadesMedida()
    {
        $this->unidadesMedida = $this->_da->obtenerUnidadesMedida();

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

$response = new Response_ObtenerUnidadesMedida();
$response->ObtenerUnidadesMedida();

if (!$response->isOK()) {
    http_response_code(500);
    echo json_encode(["message" => $response->errorMessage, "data" => []]);
    exit;
}

http_response_code(200);
echo json_encode(["message" => "Unidades de medida obtenidas exitosamente", "data" => $response->unidadesMedida]);

exit;
