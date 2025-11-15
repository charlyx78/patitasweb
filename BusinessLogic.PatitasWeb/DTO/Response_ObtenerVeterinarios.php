<?php

namespace BusinessLogicPatitasWeb\DTO;

require_once __DIR__ . '/Response.php';
require_once __DIR__ . '/../../vendor/autoload.php';

use DataAccessPatitasWeb\DataAccess_Veterinarios;
use ModelsPatitasWeb\Veterinario;

class Response_ObtenerVeterinarios extends Response {
    
    private DataAccess_Veterinarios $_da;

    public $Veterinarios = [];
    
    public function __construct()
    {
        $this->_da = new DataAccess_Veterinarios();
    }

    public function ObtenerVeterinarios()
    {
        $this->Veterinarios = $this->_da->obtenerVeterinarios();

        if (!$this->_da->isOk()) {
            $this->errorMessage = $this->_da->errorMessage;
            return;
        }

        return $this->Veterinarios;
    }
}

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER["REQUEST_METHOD"] !== "GET") {
    http_response_code(400);
    echo json_encode(["message" => "Método no permitido"]);
    exit;
}

$veterinarios = [];

$response = new Response_ObtenerVeterinarios();
$veterinarios = $response->ObtenerVeterinarios();

if (!$response->isOK()) {
    http_response_code(500);
    echo json_encode(["message" => $response->errorMessage, "data" => []]);
    exit;
}

http_response_code(200);
echo json_encode(["message" => "Veterinarios obtenidos exitosamente", "data" => $veterinarios]);

exit;
