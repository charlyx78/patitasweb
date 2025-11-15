<?php

namespace BusinessLogicPatitasWeb\DTO;

require_once __DIR__ . '/Response.php';
require __DIR__ . '/../../vendor/autoload.php';

use DataAccessPatitasWeb\DataAccess_Diagnosticos;
use ModelsPatitasWeb\Diagnostico;

class Response_InsertarDiagnostico extends Response
{
    private DataAccess_Diagnosticos $_da;

    public function __construct()
    {
        $this->_da = new DataAccess_Diagnosticos();
    }

    public function InsertarDiagnostico($diagnostico)
    {
        $this->_da->insertarDiagnostico($diagnostico);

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

$diagnostico = new Diagnostico();

$diagnostico->Peso = $_POST["peso"];
$diagnostico->Comentarios = $_POST["comentarios"];
$diagnostico->Consulta = $_POST["consulta"];

$response = new Response_InsertarDiagnostico();
$response->InsertarDiagnostico($diagnostico);

if (!$response->isOK()) {
    http_response_code(500);
    echo json_encode(["message" => $response->errorMessage]);
    exit;
}

http_response_code(200);
echo json_encode(["message" => "Diagnóstico registrado exitosamente", "data" => $_POST]);
exit();
