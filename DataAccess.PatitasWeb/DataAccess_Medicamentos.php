<?php

namespace DataAccessPatitasWeb;

require_once __DIR__ . '/DataAccess.php';

use ModelsPatitasWeb\Medicamento;
use ModelsPatitasWeb\UnidadMedida;

class DataAccess_Medicamentos extends DataAccess
{
    public function __construct()
    {
        parent::__construct();
    }

    public function insertarMedicamento(Medicamento $medicamento)
    {
        $parameters = [
            ["type" => "s", "value" => $medicamento->Nombre],
            ["type" => "d", "value" => $medicamento->Costo],
            ["type" => "d", "value" => $medicamento->Stock],
            ["type" => "i", "value" => $medicamento->UnidadMedida]
        ];

        return parent::call("SP_Insertar_Medicamento", $parameters);
    }

    public function obtenerMedicamentos()
    {
        return parent::get("SP_Obtener_Medicamentos");
    }

    public function obtenerUnidadesMedida()
    {
        return parent::get("SP_Obtener_UnidadesMedida");
    }
}
