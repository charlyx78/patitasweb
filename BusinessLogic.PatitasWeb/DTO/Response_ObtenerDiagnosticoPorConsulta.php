<?php

namespace BusinessLogicPatitasWeb\DTO;

require_once __DIR__ . "/Response.php";
require_once __DIR__ . '/../../vendor/autoload.php';

use DataAccessPatitasWeb\DataAccess_Diagnosticos;
use ModelsPatitasWeb\Diagnostico;

class Response_ObtenerDiagnosticoPorConsulta extends Response {
    
    private DataAccess_Diagnosticos $_da;
    public $diagnostico;

    public function __construct()
    {
        $this->_da = new DataAccess_Diagnosticos();
    }

    public function ObtenerDiagnosticoPorConsulta($idConsulta)
    {
        $object = $this->_da->obtenerDiagnosticoPorConsulta($idConsulta);

        if (!$this->_da->isOk()) {
            $this->errorMessage = $this->_da->errorMessage;
            return;
        }

        $this->diagnostico = new Diagnostico();
        $this->diagnostico->Id = $object[0]["Id"];
        $this->diagnostico->Peso = $object[0]["Peso"];
        $this->diagnostico->Comentarios = $object[0]["Comentarios"];

        return $this->diagnostico;
    }
}

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(400);
    echo json_encode(["message" => "Método no permitido"]);
    exit;
}

$idConsulta = $_POST["idConsulta"];

$response = new Response_ObtenerDiagnosticoPorConsulta();
$response->ObtenerDiagnosticoPorConsulta($idConsulta);

if (!$response->isOK()) {
    http_response_code(500);
    echo json_encode(["message" => $response->errorMessage, "data" => []]);
    exit;
}

http_response_code(200);
echo json_encode(["message" => "Diagnóstico obtenido exitosamente", "data" => $response->diagnostico]);
exit();
