<?php

namespace DataAccessPatitasWeb;

require_once __DIR__ . '/DataAccess.php';

use ModelsPatitasWeb\Usuario;

class DataAccess_Usuarios extends DataAccess
{
    public function __construct()
    {
        parent::__construct();
    }

    public function login($correo, $contrasenia) {
          $parameters = [
            ["type" => "s", "value" => $correo],
            ["type" => "s", "value" => $contrasenia],
        ];

        return parent::getwithParams("SP_Obtener_UsuarioLogin", $parameters);
    }
    
    public function insertarUsuario(Usuario $usuario)
    {
        $parameters = [
            ["type" => "s", "value" => $usuario->Nombre],
            ["type" => "s", "value" => $usuario->ApellidoPaterno],
            ["type" => "s", "value" => $usuario->ApellidoMaterno],
            ["type" => "i", "value" => $usuario->Sexo],
            ["type" => "s", "value" => $usuario->Correo],
            ["type" => "s", "value" => $usuario->Contrasenia],
            ["type" => "s", "value" => $usuario->Colonia],
            ["type" => "s", "value" => $usuario->Calle],
            ["type" => "i", "value" => $usuario->Municipio],
            ["type" => "s", "value" => $usuario->Telefono],
            ["type" => "i", "value" => $usuario->Rol],
        ];

        parent::call("SP_Insertar_Usuario", $parameters);
    }

    public function obtenerMunicipios()
    {
        return parent::get("SP_Obtener_Municipios");
    }

    public function obtenerSexos()
    {
        return parent::get("SP_Obtener_Sexos");
    }

    public function obtenerRoles()
    {
        return parent::get("SP_Obtener_Roles");
    }
}
