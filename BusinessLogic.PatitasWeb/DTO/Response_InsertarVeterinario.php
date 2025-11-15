<?php

namespace BusinessLogicPatitasWeb\DTO;

require_once __DIR__ . '/Response.php';
require __DIR__ . '/../../vendor/autoload.php';

use DataAccessPatitasWeb\DataAccess_Veterinarios;
use ModelsPatitasWeb\Veterinario;
use CommonPatitasWeb\UsuarioSesion;

class Response_InsertarVeterinario extends Response
{
    private DataAccess_Veterinarios $_da;

    public function __construct()
    {
        $this->_da = new DataAccess_Veterinarios();
    }

    public function InsertarVeterinario($veterinario)
    {
        $this->_da->insertarVeterinario($veterinario);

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

$veterinario = new Veterinario();
$usuarioSesion = UsuarioSesion::getUsuarioSesion();

$veterinario->Especialidad = $_POST["especialidad"];
$veterinario->CedulaProfesional = $_POST["cedulaProfesional"];
$veterinario->IdUsuario = $usuarioSesion["Id"];

$response = new Response_InsertarVeterinario();
$response->InsertarVeterinario($veterinario);

if (!$response->isOK()) {
    http_response_code(500);
    echo json_encode(["message" => $response->errorMessage]);
    exit;
}

session_destroy();

http_response_code(200);
echo json_encode(["message" => "Veterinario registrado exitosamente. Por favor inicie sesión de nuevo."]);
exit();
