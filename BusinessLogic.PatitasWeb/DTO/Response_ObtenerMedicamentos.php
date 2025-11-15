<?php

namespace BusinessLogicPatitasWeb\DTO;

require_once __DIR__ . '/../../vendor/autoload.php';

use DataAccessPatitasWeb\DataAccess_Medicamentos;
use ModelsPatitasWeb\Medicamento;

class Response_ObtenerMedicamentos extends Response
{

    private DataAccess_Medicamentos $_da;

    public $medicamentos = [];

    public function __construct()
    {
        $this->_da = new DataAccess_Medicamentos();
    }

    public function ObtenerMedicamentos()
    {
        $consulta = $this->_da->obtenerMedicamentos();

        if (count($consulta) == 0) {
            $this->errorMessage = "No se encontraron medicamentos registrados en el sistema.";
            return;
        }

        foreach ($consulta as $object) {
            $medicamento = new Medicamento();
            $medicamento->Id = $object["Id"];
            $medicamento->Nombre = $object["Nombre"];
            $medicamento->Costo = $object["Costo"];
            $medicamento->Stock = $object["Stock"];
            $medicamento->UnidadMedida = $object["UnidadMedida"];

            array_push($this->medicamentos, $medicamento);
        }

        if (!$this->_da->isOk()) {
            $this->errorMessage = $this->_da->errorMessage;
            return;
        }

        return $this->medicamentos;
    }
}

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER["REQUEST_METHOD"] !== "GET") {
    http_response_code(400);
    echo json_encode(["message" => "Método no permitido"]);
    exit;
}

$response = new Response_ObtenerMedicamentos();
$response->ObtenerMedicamentos();

if (!$response->isOK()) {
    http_response_code(500);
    echo json_encode(["message" => $response->errorMessage, "data" => []]);
    exit;
}

http_response_code(200);
echo json_encode(["message" => "Medicamentos obtenidos exitosamente", "data" => $response->medicamentos]);

exit;
