<?php

namespace DataAccessPatitasWeb;

require_once __DIR__ . '/DataAccess.php';

use ModelsPatitasWeb\Consulta;

class DataAccess_Consultas extends DataAccess
{
    public function __construct()
    {
        parent::__construct();
    }

    public function obtenerServicios()
    {
        return parent::get("SP_Obtener_Servicios");
    }

    public function obtenerHorariosPorVeterinario($fecha, $idVeterinario)
    {
        $parameters = [
            ["type" => "s", "value" => $fecha],
            ["type" => "i", "value" => $idVeterinario],
        ];
        return parent::getWithParams("SP_Obtener_HorariosPorVeterinario", $parameters);
    }

    public function obtenerConsultasPorDuenio($idUsuario)
    {
        $parameters = [
            ["type" => "i", "value" => $idUsuario]
        ];
        return parent::getWithParams("SP_Obtener_Consultas_PorDuenio", $parameters);
    }

    public function obtenerConsultasPorVeterinario($idVeterinario)
    {
        $parameters = [
            ["type" => "i", "value" => $idVeterinario]
        ];
        return parent::getWithParams("SP_Obtener_Consultas_PorVeterinario", $parameters);
    }

    public function insertarConsulta(Consulta $consulta)
    {
        $parameters = [
            ["type" => "s", "value" => $consulta->Motivo],
            ["type" => "s", "value" => $consulta->Fecha],
            ["type" => "s", "value" => $consulta->Hora],
            ["type" => "i", "value" => $consulta->Veterinario],
            ["type" => "i", "value" => $consulta->Mascota],
            ["type" => "i", "value" => $consulta->Servicio],
        ];
        return parent::call("SP_Insertar_Consulta", $parameters);
    }
}
