<?php

namespace DataAccessPatitasWeb;

use ModelsPatitasWeb\Mascota;

require_once __DIR__ . "/DataAccess.php";
require_once __DIR__ . '/../vendor/autoload.php';

class DataAccess_Mascotas extends DataAccess
{

    public function insertarMascota(Mascota $mascota)
    {
        $parameters = [
            ["type" => "s", "value" => $mascota->Nombre],
            ["type" => "i", "value" => $mascota->Especie],
            ["type" => "i", "value" => $mascota->Raza],
            ["type" => "i", "value" => $mascota->Sexo],
            ["type" => "s", "value" => $mascota->FechaNacimiento],
            ["type" => "i", "value" => $mascota->Usuario],
        ];

        return parent::call("SP_Insertar_Mascota", $parameters);
    }

    public function obtenerMascotasPorDuenio($idDuenio): array | null
    {
        $parameters = [
            ["type" => "i", "value" => $idDuenio],
        ];

        return parent::getWithParams("SP_Obtener_Mascotas_PorDuenio", $parameters);
    }

    public function eliminarMascota($idMascota): array | null
    {
        $parameters = [
            ["type" => "i", "value" => $idMascota],
        ];

        return parent::call("SP_Eliminar_Mascota", $parameters);
    }

    public function obtenerEspecies() {
        return parent::get("SP_Obtener_Especies");
    }

    public function obtenerRazas() {
        return parent::get("SP_Obtener_Razas");
    }
}
