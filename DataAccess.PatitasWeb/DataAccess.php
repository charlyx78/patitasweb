<?php

namespace DataAccessPatitasWeb;

use Error;
use mysqli;

class DataAccess
{
    protected $connection;

    public $errorMessage;

    public function __construct()
    {
        $this->connection = new mysqli('localhost:3306', 'root', '', 'patitas');

        if ($this->connection->connect_error) {
            $this->errorMessage = "Error de conexión: " . $this->connection->connect_error;
        }
    }

    public function call($storedProcedure, $parameters)
    {
        $placeholders = implode(',', array_fill(0, count($parameters), '?'));
        $query = "CALL {$storedProcedure}({$placeholders})";

        $stmt = $this->connection->prepare($query);

        if (!$stmt) {
            $this->errorMessage =  $this->connection->error;
            return [];
        }

        $types = '';
        $values = [];

        foreach ($parameters as $param) {
            $types .= $param['type'];
            $values[] = $param['value'];
        }

        $stmt->bind_param($types, ...$values);

        if (!$stmt->execute()) {
            $this->errorMessage = $stmt->error;
            return [];
        }
    }

    public function getwithParams($storedProcedure, $parameters)
    {
        $output = [];

        $placeholders = implode(',', array_fill(0, count($parameters), '?'));
        $query = "CALL {$storedProcedure}({$placeholders})";

        $stmt = $this->connection->prepare($query);

        if (!$stmt) {
            $this->errorMessage =  $this->connection->error;
            return [];
        }

        $types = '';
        $values = [];

        foreach ($parameters as $param) {
            $types .= $param['type'];
            $values[] = $param['value'];
        }

        $stmt->bind_param($types, ...$values);

        if (!$stmt->execute()) {
            $this->errorMessage = $stmt->error;
            return [];
        }

        $result = $stmt->get_result();

        while ($row = $result->fetch_assoc()) {
            $output[] = $row;
        }

        $stmt->close();
        return $output;
    }

    public function get($storedProcedure)
    {
        $output = [];

        $query = "CALL {$storedProcedure}()";

        $stmt = $this->connection->prepare($query);

        if (!$stmt) {
            $this->errorMessage = $this->connection->error;
            return [];
        }

        if (!$stmt->execute()) {
            $this->errorMessage = $stmt->error;
            $stmt->close();

            return [];
        }

        $result = $stmt->get_result();

        while ($row = $result->fetch_assoc()) {
            $output[] = $row;
        }

        $result->free();
        $stmt->close();
        return $output;
    }

    public function isOk()
    {
        return $this->errorMessage == "";
    }

    public function disconnect()
    {
        if ($this->connection) {
            $this->connection->close();
        }
    }
}
