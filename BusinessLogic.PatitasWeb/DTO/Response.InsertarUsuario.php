
<?php

namespace BusinessLogic;

require __DIR__ . '/vendor/autoload.php';

use DataAccess\DataAccess_Usuarios;
use Models\Usuario;

class ResponseInsertarUsuario extends Response
{
    private DataAccess_Usuarios $_da;

    public $usuario;

    public function __construct()
    {
        $this->_da = new DataAccess_Usuarios();
    }

    public function InsertarUsuario($usuario)
    {
        $this->usuario = $this->_da->insertarUsuario($usuario);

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

$response = new ResponseInsertarUsuario();
$response->InsertarUsuario($usuario);

if (!$response->isOK()) {
    http_response_code(500);
    echo json_encode(["message" => $response->errorMessage]);
    exit;
}

http_response_code(200);
echo json_encode(["message" => "Usuario registrado exitosamente", "data" => $_POST]);
exit();
