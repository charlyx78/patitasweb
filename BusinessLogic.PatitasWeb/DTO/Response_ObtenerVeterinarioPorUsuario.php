<?php

namespace BusinessLogicPatitasWeb\DTO;

require_once __DIR__ . '/Response.php';
require_once __DIR__ . '/../../vendor/autoload.php';

use DataAccessPatitasWeb\DataAccess_Veterinarios;
use ModelsPatitasWeb\Veterinario;

class Response_ObtenerVeterinarioPorUsuario extends Response {
    
    private DataAccess_Veterinarios $_da;

    public $Veterinario;
    
    public function __construct()
    {
        $this->_da = new DataAccess_Veterinarios();
    }

    public function ObtenerVeterinarioPorUsuario($idUsuario)
    {
        $this->Veterinario = $this->_da->obtenerVeterinarioPorUsuario($idUsuario);

        if (!$this->_da->isOk()) {
            $this->errorMessage = $this->_da->errorMessage;
            return;
        }

        return $this->Veterinario;
    }
}