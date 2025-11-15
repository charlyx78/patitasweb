<?php

namespace BusinessLogicPatitasWeb\DTO;

require_once __DIR__ . '/Response.php';
require __DIR__ . '/../../vendor/autoload.php';

use DataAccessPatitasWeb\DataAccess_Medicamentos;
use ModelsPatitasWeb\Medicamento;

class Response_InsertarMedicamento extends Response
{
    private DataAccess_Medicamentos $_da;

    public function __construct()
    {
        $this->_da = new DataAccess_Medicamentos();
    }

    public function InsertarMedicamento(Medicamento $medicamento)
    {
        $this->_da->insertarMedicamento($medicamento);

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

$medicamento = new Medicamento();

$medicamento->Nombre = $_POST["nombre"];
$medicamento->Costo = floatval($_POST["costo"]);
$medicamento->Stock = floatval($_POST["stock"]);
$medicamento->UnidadMedida = $_POST["unidadMedida"];

$response = new Response_InsertarMedicamento();
$response->InsertarMedicamento($medicamento);

if (!$response->isOK()) {
    http_response_code(500);
    echo json_encode(["message" => $response->errorMessage]);
    exit;
}

http_response_code(200);
echo json_encode(["message" => "Medicamento registrado exitosamente."]);
exit;
