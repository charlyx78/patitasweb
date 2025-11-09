<?php

require_once("DataAccess.php");
require_once("../../Models.PatitasWeb/Mascota.php");
include_once("../../BusinessLogic.PatitasWeb/Models/MascotaView.php");

class DataAccess_Mascotas extends DataAccess
{

    public function obtenerMascotasPorDuenio($idDuenio): array | null
    {
        $mascotas = [];

        $parameters = [
            ["type" => "i", "value" => $idDuenio],
        ];

        $result = parent::get("SP_Obtener_Mascotas_PorDuenio", $parameters);


        if (count($result) == 0) {
            $this->errorMessage = "Usuario sin mascotas registradas.";
            return null;
        }

        foreach($result as $mascota) {
            $mascotaView = new MascotaView();
            $mascotaView->idMascota = $mascota["idMascota"];
            $mascotaView->nombre = $mascota["nombre"];
            $mascotaView->especie = $mascota["especie"];
            $mascotaView->raza = $mascota["raza"];
            $mascotaView->sexo = $mascota["sexo"];
            $mascotaView->fechaNacimiento = $mascota["fechaNacimiento"];
            $mascotaView->idDuenio = $mascota["idDuenio"];
            $mascotaView->nombreDuenio = $mascota["nombreDuenio"];

            array_push($mascotas, $mascotaView);
        }

        return $mascotas;
    }
}
