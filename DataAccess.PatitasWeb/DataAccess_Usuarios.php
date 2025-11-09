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


    public function obtenerMunicipios()
    {
        return parent::get("SP_Obtener_Municipios");
    }
}
