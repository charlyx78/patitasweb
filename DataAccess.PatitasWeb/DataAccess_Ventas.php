<?php

namespace DataAccessPatitasWeb;

require_once __DIR__ . '/DataAccess.php';

use ModelsPatitasWeb\Venta;

class DataAccess_Ventas extends DataAccess
{
    public function __construct()
    {
        parent::__construct();
    }

    public function insertarVenta(Venta $venta)
    {
        $parameters = [
            ["type" => "i", "value" => $venta->Diagnostico],
            ["type" => "i", "value" => $venta->Medicamento],
            ["type" => "d", "value" => $venta->Cantidad],
            ["type" => "d", "value" => $venta->Total],
        ];
        return parent::call("SP_Insertar_Venta", $parameters);
    }

    public function obtenerResumenVentasPorVeterinario($idVeterinario)
    {
        $parameters = [
            ["type" => "i", "value" => $idVeterinario],
        ];
        return parent::getWithParams("SP_Obtener_Resumen_Ventas_PorVeterinario", $parameters);
    }
}
