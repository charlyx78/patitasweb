<?php

namespace BusinessLogicPatitasWeb\DTO;

require_once __DIR__ . '/../../vendor/autoload.php';

use DataAccessPatitasWeb\DataAccess_Mascotas;
use ModelsPatitasWeb\Raza;

class Response_ObtenerRazas extends Response
{

    private DataAccess_Mascotas $_da;

    public function __construct()
    {
        $this->_da = new DataAccess_Mascotas();
    }

    public function ObtenerRazas()
    {
        $razas = [];
        $consulta = $this->_da->obtenerRazas();

        if (count($consulta) == 0) {
            $this->errorMessage = "No se encontraron razas registradas en el sistema.";
            return;
        }

        foreach ($consulta as $object) {
            $raza = new Raza();
            $raza->Id = $object["Id"];
            $raza->Nombre = $object["Nombre"];

            array_push($razas, $raza);
        }

        if (!$this->_da->isOk()) {
            $this->errorMessage = $this->_da->errorMessage;
            return;
        }

        return $razas;
    }
}

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER["REQUEST_METHOD"] !== "GET") {
    http_response_code(400);
    echo json_encode(["message" => "Método no permitido"]);
    exit;
}

$razas = [];

$response = new Response_ObtenerRazas();
$razas = $response->ObtenerRazas();

if (!$response->isOK()) {
    http_response_code(500);
    echo json_encode(["message" => $response->errorMessage, "data" => []]);
    exit;
}

http_response_code(200);
echo json_encode(["message" => "Roles obtenidos exitosamente", "data" => $razas]);

exit;
