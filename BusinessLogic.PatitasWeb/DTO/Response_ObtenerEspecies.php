<?php

namespace BusinessLogicPatitasWeb\DTO;

require_once __DIR__ . '/../../vendor/autoload.php';

use DataAccessPatitasWeb\DataAccess_Mascotas;
use ModelsPatitasWeb\Especie;

class Response_ObtenerEspecies extends Response {
    
    private DataAccess_Mascotas $_da;
    
    public function __construct()
    {
        $this->_da = new DataAccess_Mascotas();
    }

    public function ObtenerEspecies()
    {
        $especies = [];
        $consulta = $this->_da->obtenerEspecies();

        if(count($consulta) == 0) {
            $this->errorMessage = "No se encontraron especies registradas en el sistema.";
            return;
        }

        foreach($consulta as $object) {
            $especie = new Especie();
            $especie->Id = $object["Id"];
            $especie->Nombre = $object["Nombre"];
            
            array_push($especies,$especie);
        }

        if (!$this->_da->isOk()) {
            $this->errorMessage = $this->_da->errorMessage;
            return;
        }

        return $especies;
    }
}

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER["REQUEST_METHOD"] !== "GET") {
    http_response_code(400);
    echo json_encode(["message" => "Método no permitido"]);
    exit;
}

$especies = [];

$response = new Response_ObtenerEspecies();
$especies = $response->ObtenerEspecies();

if (!$response->isOK()) {
    http_response_code(500);
    echo json_encode(["message" => $response->errorMessage, "data" => []]);
    exit;
}

http_response_code(200);
echo json_encode(["message" => "Especies obtenidas exitosamente", "data" => $especies]);

exit;
