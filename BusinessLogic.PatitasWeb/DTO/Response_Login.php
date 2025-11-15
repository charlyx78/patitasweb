<?php

namespace BusinessLogicPatitasWeb\DTO;

require_once __DIR__ . '/Response.php';
require_once __DIR__ . '/../../vendor/autoload.php';

use CommonPatitasWeb\Constants;
use DataAccessPatitasWeb\DataAccess_Usuarios;

class ResponseLogin extends Response
{
    private DataAccess_Usuarios $_da;

    public $usuario;

    public function __construct()
    {
        $this->_da = new DataAccess_Usuarios();
    }

    public function Login($correo, $contrasenia)
    {
        $this->usuario = $this->_da->login($correo, $contrasenia);

        if (!$this->_da->isOk()) {
            $this->errorMessage = $this->_da->errorMessage;
            return;
        }

        if ($this->usuario  == null) {
            $this->errorMessage = "Usuario o contraseña incorrectos, por favor verifique la información e intentélo de nuevo.";
            return;
        }

        return $this->usuario;
    }
}

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(400);
    echo json_encode(["message" => "Método no permitido"]);
    exit;
}

$correo = $_POST["correo"];
$contrasenia = $_POST["contrasenia"];

$response = new ResponseLogin();
$response->Login($correo, $contrasenia);

if (!$response->isOK()) {
    http_response_code(500);
    echo json_encode(["message" => $response->errorMessage]);
    exit;
}

$usuarioSesion = $response->usuario[0];

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($usuarioSesion["Rol"] == Constants::$NOMBRE_ROL_VETERINARIO) {
    $responseObtenerVeterinario = new Response_ObtenerVeterinarioPorUsuario();
    $responseObtenerVeterinario->ObtenerVeterinarioPorUsuario($usuarioSesion["Id"]);

    if (!$responseObtenerVeterinario->isOK()) {
        http_response_code(500);
        echo json_encode(["message" => $responseObtenerVeterinario->errorMessage]);
        exit;
    }

    $veterinarioSesion = $responseObtenerVeterinario->Veterinario;

    $_SESSION["veterinarioSesion"] = serialize($veterinarioSesion);
}

$_SESSION["usuarioSesion"] = serialize($usuarioSesion);

http_response_code(200);
echo json_encode(["message" => "Inicio de sesión exitoso!"]);
exit;
