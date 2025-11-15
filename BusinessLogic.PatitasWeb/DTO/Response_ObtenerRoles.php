<?php

namespace BusinessLogicPatitasWeb\DTO;

require_once __DIR__ . '/../../vendor/autoload.php';

use DataAccessPatitasWeb\DataAccess_Usuarios;

class Response_ObtenerRoles extends Response {
    
    private DataAccess_Usuarios $_da;
    public $roles = [];
    
    public function __construct()
    {
        $this->_da = new DataAccess_Usuarios();
    }

    public function ObtenerRoles()
    {
        $this->roles = $this->_da->obtenerRoles();

        if (!$this->_da->isOk()) {
            $this->errorMessage = $this->_da->errorMessage;
            return;
        }
    }
}

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER["REQUEST_METHOD"] !== "GET") {
    http_response_code(400);
    echo json_encode(["message" => "Método no permitido"]);
    exit;
}

$response = new Response_ObtenerRoles();
$response->ObtenerRoles();

if (!$response->isOK()) {
    http_response_code(500);
    echo json_encode(["message" => $response->errorMessage, "data" => []]);
    exit;
}

http_response_code(200);
echo json_encode(["message" => "Roles obtenidos exitosamente", "data" => $response->roles]);

exit;
