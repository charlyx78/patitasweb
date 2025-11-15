<?php

namespace BusinessLogicPatitasWeb\DTO;

require_once __DIR__ . '/../../vendor/autoload.php';

use DataAccessPatitasWeb\DataAccess_Veterinarios;
use ModelsPatitasWeb\Especialidad;

class Response_ObtenerEspecialidades extends Response {
    
    private DataAccess_Veterinarios $_da;
    
    public $Especialidades = [];

    public function __construct()
    {
        $this->_da = new DataAccess_Veterinarios();
    }

    public function ObtenerEspecialidades()
    {
        $consulta = $this->_da->obtenerEspecialidades();

        if(count($consulta) == 0) {
            $this->errorMessage = "No se encontraron especialidades registradas en el sistema.";
            return;
        }

        foreach($consulta as $object) {
            $especialidad = new Especialidad();
            $especialidad->Id = $object["Id"];
            $especialidad->Nombre = $object["Nombre"];
            
            array_push($this->Especialidades,$especialidad);
        }

        if (!$this->_da->isOk()) {
            $this->errorMessage = $this->_da->errorMessage;
            return;
        }

        return $this->Especialidades;
    }
}

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER["REQUEST_METHOD"] !== "GET") {
    http_response_code(400);
    echo json_encode(["message" => "Método no permitido"]);
    exit;
}

$response = new Response_ObtenerEspecialidades();
$response->ObtenerEspecialidades();

if (!$response->isOK()) {
    http_response_code(500);
    echo json_encode(["message" => $response->errorMessage, "data" => []]);
    exit;
}

http_response_code(200);
echo json_encode(["message" => "Especialidades obtenidas exitosamente", "data" => $response->Especialidades]);

exit;
