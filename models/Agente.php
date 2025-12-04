<?php
// models/Agente.php

require_once 'core/Database.php';

class Agente {
    private $conn;
    private $table_name = "agentes";

    public $id;
    public $nombre;
    public $email;
    public $telefono;

    public function __construct() {
        // Usa el Singleton (Database::getInstance())
        $this->conn = Database::getInstance()->getConnection();
    }

    // Método para verificar credenciales de login (básico)
    public function login($usuario, $password) {
        // En un sistema real, el password estaría hasheado, pero usamos el de prueba '1234'
        $query = "SELECT id, nombre FROM usuarios WHERE usuario = :usuario AND password = :password LIMIT 0,1";
        
        $stmt = $this->conn->prepare($query);

        // Limpieza de datos
        $usuario = htmlspecialchars(strip_tags($usuario));
        $password = htmlspecialchars(strip_tags($password));

        $stmt->bindParam(":usuario", $usuario);
        $stmt->bindParam(":password", $password);

        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            $this->id = $row['id'];
            $this->nombre = $row['nombre'];
            return true;
        }
        return false;
    }
    
    // Método para obtener un agente por ID (útil para el dashboard)
    public function readOne() {
        $query = "SELECT id, nombre, email, telefono FROM " . $this->table_name . " WHERE id = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    // Aquí irían readAll, create, update, etc.
}