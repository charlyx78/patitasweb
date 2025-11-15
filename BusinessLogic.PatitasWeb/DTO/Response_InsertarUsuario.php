<?php

namespace BusinessLogicPatitasWeb\DTO;

require_once __DIR__ . '/Response.php';
require __DIR__ . '/../../vendor/autoload.php';

use DataAccessPatitasWeb\DataAccess_Usuarios;
use ModelsPatitasWeb\Usuario;
use DataAccessPatitasWeb\DataAccess_Veterinarios;
use ModelsPatitasWeb\Veterinario;

class Response_InsertarUsuario extends Response
{
    private DataAccess_Usuarios $_da_usu;
    private DataAccess_Veterinarios $_da_vet;

    public function __construct()
    {
        $this->_da_usu = new DataAccess_Usuarios();
        $this->_da_vet = new DataAccess_Veterinarios();
    }

    public function InsertarUsuario($usuario)
    {
        $this->_da_usu->insertarUsuario($usuario);

        if (!$this->_da_usu->isOk()) {
            $this->errorMessage = $this->_da_usu->errorMessage;
            return;
        }
    }

    public function InsertarVeterinario(Veterinario $veterinario)
    {
        $this->_da_vet->insertarVeterinario($veterinario);

        if (!$this->_da_vet->isOk()) {
            $this->errorMessage = $this->_da_vet->errorMessage;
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

$usuario = new Usuario();

$usuario->Nombre = $_POST["nombre"];
$usuario->ApellidoPaterno = $_POST["apellidoPaterno"];
$usuario->ApellidoMaterno = $_POST["apellidoMaterno"];
$usuario->Correo = $_POST["correo"];
$usuario->Contrasenia = $_POST["contrasenia"];
$usuario->Sexo = $_POST["sexo"];
$usuario->Telefono = $_POST["telefono"];
$usuario->Colonia = $_POST["colonia"];
$usuario->Calle = $_POST["calle"];
$usuario->Municipio = $_POST["municipio"];
$usuario->Rol = $_POST["rol"];

$response = new Response_InsertarUsuario();
$usuario->Id = $response->InsertarUsuario($usuario);

if (!$response->isOK()) {
    http_response_code(500);
    echo json_encode(["message" => $response->errorMessage]);
    exit;
}

http_response_code(200);
echo json_encode(["message" => "Usuario registrado exitosamente", "data" => $usuario]);
exit;
