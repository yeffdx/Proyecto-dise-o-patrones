<?php
// models/Cliente.php

require_once 'core/Database.php';

class Cliente {
    private $conn;
    private $table_name = "clientes";

    public $id;
    public $nombre;
    public $telefono;

    public function __construct() {
        $this->conn = Database::getInstance()->getConnection();
    }

    // Método para leer la información de un solo cliente
    public function readOne() {
        $query = "SELECT nombre, telefono FROM " . $this->table_name . " WHERE id = ? LIMIT 0,1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            $this->nombre = $row['nombre'];
            $this->telefono = $row['telefono'];
            return true;
        }
        return false;
    }
    
    // Aquí irían otros métodos: create(), readAll(), update(), delete(), etc.
}