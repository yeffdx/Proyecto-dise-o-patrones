<?php
// core/Database.php

// Incluir la configuración para usar las constantes DB_HOST, DB_NAME, etc.
require_once 'Config.php';

// PATRÓN CREACIONAL: SINGLETON
class Database {
    // 1. Almacena la única instancia de la clase
    private static $instance = null; 
    
    // 2. Almacena el objeto de conexión PDO
    private $connection; 

    // 3. El constructor es privado para evitar instanciación externa (clave del Singleton)
    private function __construct() {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        
        try {
            // Conexión usando PDO
            $this->connection = new PDO($dsn, DB_USER, DB_PASS);
            
            // Configuración para lanzar excepciones en errores de SQL
            $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
        } catch (PDOException $e) {
            die("Error de conexión a la Base de Datos: " . $e->getMessage());
        }
    }

    // 4. Método estático público: Proporciona el punto de acceso global a la instancia única
    public static function getInstance(): Database {
        if (self::$instance == null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    // 5. Método para obtener el objeto de conexión PDO para ejecutar queries
    public function getConnection(): PDO {
        return $this->connection;
    }

    // 6. Impedir clonación y deserialización para mantener la unicidad del Singleton
    private function __clone() {}
    public function __wakeup() {}
}

/*
Uso en cualquier parte de la aplicación:
$conn = Database::getInstance()->getConnection(); 
*/