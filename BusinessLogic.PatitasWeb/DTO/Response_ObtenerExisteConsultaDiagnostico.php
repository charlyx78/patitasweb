<?php

namespace BusinessLogicPatitasWeb\DTO;

require_once __DIR__ . '/../../vendor/autoload.php';

use DataAccessPatitasWeb\DataAccess_Diagnosticos;

class Response_ObtenerExisteConsultaDiagnostico extends Response {
    
    private DataAccess_Diagnosticos $_da;
    public $existe;
    
    public function __construct()
    {
        $this->_da = new DataAccess_Diagnosticos();
    }

    public function ObtenerExisteConsultaDiagnostico($idConsulta)
    {
        $this->existe = $this->_da->obtenerExisteConsultaDiagnostico($idConsulta);

        if (!$this->_da->isOk()) {
            $this->errorMessage = $this->_da->errorMessage;
            return;
        }

        return $this->existe;
    }
}

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER["REQUEST_METHOD"] !== "GET") {
    http_response_code(400);
    echo json_encode(["message" => "Método no permitido"]);
    exit;
}

$idConsulta = $_GET['consulta'];

$response = new Response_ObtenerExisteConsultaDiagnostico();
$response->ObtenerExisteConsultaDiagnostico($idConsulta);

if (!$response->isOK()) {
    http_response_code(500);
    echo json_encode(["message" => $response->errorMessage, "data" => []]);
    exit;
}

http_response_code(200);
echo json_encode(["message" => "Consulta existe obtenida exitosamente", "data" => $response->existe[0]["Existe"]]);

exit;
