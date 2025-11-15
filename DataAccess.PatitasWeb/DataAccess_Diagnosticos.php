<?php

namespace DataAccessPatitasWeb;

require_once __DIR__ . '/DataAccess.php';

use ModelsPatitasWeb\Diagnostico;

class DataAccess_Diagnosticos extends DataAccess
{
    public function __construct()
    {
        parent::__construct();
    }

    public function insertarDiagnostico(Diagnostico $diagnostico)
    {
        $parameters = [
            ["type" => "d", "value" => $diagnostico->Peso],
            ["type" => "s", "value" => $diagnostico->Comentarios],
            ["type" => "i", "value" => $diagnostico->Consulta],
        ];
        return parent::call("SP_Insertar_Diagnostico", $parameters);
    }

    public function obtenerExisteConsultaDiagnostico($idConsulta)
    {
        $parameters = [
            ["type" => "i", "value" => $idConsulta]
        ];
        return parent::getWithParams("SP_Obtener_Existe_Consulta_Diagnostico", $parameters);
    }

    public function obtenerDiagnosticoPorConsulta($idConsulta)
    {
        $parameters = [
            ["type" => "i", "value" => $idConsulta]
        ];
        return parent::getWithParams("SP_Obtener_Diagnostico_PorConsulta", $parameters);
    }
}
