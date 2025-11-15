<?php

namespace BusinessLogicPatitasWeb\DTO;

require_once __DIR__ . '/../../vendor/autoload.php';

use DataAccessPatitasWeb\DataAccess_Consultas;

class Response_ObtenerHorariosPorVeterinario extends Response {
    
    private DataAccess_Consultas $_da;
    public $servicios = [];
    
    public function __construct()
    {
        $this->_da = new DataAccess_Consultas();
    }

    public function ObtenerHorariosPorVeterinario($fecha, $idVeterinario)
    {
        $this->servicios = $this->_da->obtenerHorariosPorVeterinario($fecha, $idVeterinario);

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

$fecha = $_POST["fecha"];
$idVeterinario = $_POST["veterinario"];

$response = new Response_ObtenerHorariosPorVeterinario();
$response->ObtenerHorariosPorVeterinario($fecha, $idVeterinario);

if (!$response->isOK()) {
    http_response_code(500);
    echo json_encode(["message" => $response->errorMessage, "data" => []]);
    exit;
}

http_response_code(200);
echo json_encode(["message" => "Horarios disponibles obtenidos exitosamente", "data" => $response->servicios]);

exit;
