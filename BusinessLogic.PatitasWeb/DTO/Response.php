<?php

namespace BusinessLogicPatitasWeb\DTO;

class Response {
    public $errorMessage;

    public function isOK() {
        return $this->errorMessage == "";
    }
}