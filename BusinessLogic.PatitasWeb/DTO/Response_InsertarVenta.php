<?php

namespace BusinessLogicPatitasWeb\DTO;

require_once __DIR__ . '/Response.php';
require __DIR__ . '/../../vendor/autoload.php';

use DataAccessPatitasWeb\DataAccess_Ventas;
use ModelsPatitasWeb\Venta;

class Response_InsertarVenta extends Response
{
    private DataAccess_Ventas $_da;

    public function __construct()
    {
        $this->_da = new DataAccess_Ventas();
    }

    public function InsertarVenta($venta)
    {
        $this->_da->insertarVenta($venta);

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

$diagnostico = $_POST["diagnostico"];

$medicamentos = $_POST["medicamentos"];
$medicamentos = json_decode($medicamentos, true);

foreach($medicamentos as $medicamento) {
    $venta = new Venta();
    
    $venta->Diagnostico = $diagnostico;
    $venta->Medicamento = $medicamento["id"];
    $venta->Cantidad = $medicamento["cantidad"];
    $venta->Total = $medicamento["total"];
    
    $response = new Response_InsertarVenta();
    $response->InsertarVenta($venta);
}

if (!$response->isOK()) {
    http_response_code(500);
    echo json_encode(["message" => $response->errorMessage]);
    exit;
}

http_response_code(200);
echo json_encode(["message" => "Venta registrada exitosamente", "data" => $_POST]);
exit();
