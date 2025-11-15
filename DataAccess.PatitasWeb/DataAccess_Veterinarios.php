<?php

namespace DataAccessPatitasWeb;

require_once __DIR__ . '/DataAccess.php';

use ModelsPatitasWeb\Veterinario;

class DataAccess_Veterinarios extends DataAccess
{
    public function __construct()
    {
        parent::__construct();
    }

    public function insertarVeterinario(Veterinario $veterinario)
    {
        $parameters = [
            ["type" => "s", "value" => $veterinario->CedulaProfesional],
            ["type" => "s", "value" => $veterinario->Especialidad],
            ["type" => "i", "value" => $veterinario->IdUsuario]
        ];

        parent::call("SP_Insertar_Veterinario", $parameters);
    }

    public function obtenerVeterinarioPorUsuario($idUsuario)
    {
        $parameters = [
            ["type" => "i", "value" => $idUsuario],
        ];
        return parent::getWithParams("SP_Obtener_VeterinarioPorUsuario", $parameters);
    }

    public function obtenerVeterinarios()
    {
        return parent::get("SP_Obtener_Veterinarios");
    }

    public function obtenerMunicipios()
    {
        return parent::get("SP_Obtener_Municipios");
    }

    public function obtenerSexos()
    {
        return parent::get("SP_Obtener_Sexos");
    }
    
    public function obtenerEspecialidades()
    {
        return parent::get("SP_Obtener_Especialidades");
    }

    public function obtenerRoles()
    {
        return parent::get("SP_Obtener_Roles");
    }
}
