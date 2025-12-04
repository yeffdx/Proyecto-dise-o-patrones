<?php
// models/Llamada.php

require_once 'core/Database.php';
// Integración con el Patrón State
require_once 'patterns/behavioral/LlamadaContext.php';
require_once 'patterns/behavioral/PENDIENTE_State.php';
require_once 'patterns/behavioral/ATENDIDA_State.php';
require_once 'patterns/behavioral/FINALIZADA_State.php';
// Integración con el Patrón Decorator
require_once 'patterns/structural/ILlamada.php'; 


// La clase Llamada implementa la interfaz base del Decorator (ILlamada)
class Llamada implements ILlamada {
    private $conn;
    private $table_name = "llamadas";
    
    // Propiedades del objeto de la base de datos
    public $id;
    public $id_cliente;
    public $id_agente;
    public $descripcion;
    public $estado; 

    // Propiedad para el Patrón State (el contexto que gestiona el estado)
    public $context;

    public function __construct() {
        $this->conn = Database::getInstance()->getConnection();
    }

    // ============================================
    // INTEGRACIÓN: PATRÓN STATE (Manejo del estado)
    // ============================================

    // Método para inicializar el contexto del patrón State
    public function initializeState() {
        if (!$this->id) return false;
        
        // 1. Cargar el estado actual de la BD
        $this->readOne();
        $estado_actual = $this->estado;

        // 2. Mapear el estado de la BD a la clase de Estado concreta
        $initialState = null;
        switch ($estado_actual) {
            case 'pendiente':
                $initialState = new PENDIENTE_State();
                break;
            case 'atendida':
                $initialState = new ATENDIDA_State(); 
                break;
            case 'finalizada':
                $initialState = new FINALIZADA_State(); 
                break;
            default:
                $initialState = new PENDIENTE_State();
                break;
        }
        
        // 3. Crear el contexto de la llamada con el estado inicial
        if ($initialState) {
            $this->context = new LlamadaContext($this->id, $initialState);
            return true;
        }
        return false;
    }

    // ============================================
    // INTEGRACIÓN: PATRÓN DECORATOR (Implementación de ILlamada)
    // ============================================
    
    // Método getDescripcion requerido por ILlamada (el Decorator lo usará como base)
    public function getDescripcion(): string {
        // Aseguramos que la descripción esté cargada antes de devolverla
        if (!$this->descripcion) {
             $this->readOne();
        }
        return $this->descripcion;
    }

    // Método getCostoEstimado requerido por ILlamada (el Decorator lo usará como base)
    public function getCostoEstimado(): float {
        // Costo base simulado para la llamada
        return 2.50; 
    }

    // ============================================
    // MÉTODOS CRUD ESTÁNDAR
    // ============================================

    // Método para leer una sola llamada y popular las propiedades
    public function readOne() {
        $query = "SELECT id, id_cliente, id_agente, descripcion, estado 
                  FROM " . $this->table_name . " WHERE id = ? LIMIT 0,1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            $this->id_cliente = $row['id_cliente'];
            $this->id_agente = $row['id_agente'];
            $this->descripcion = $row['descripcion'];
            $this->estado = $row['estado'];
            return true;
        }
        return false;
    }
    
    // Método para obtener todas las llamadas con datos del cliente y agente
    public function readAll() {
        $query = "SELECT l.*, c.nombre as nombre_cliente, a.nombre as nombre_agente
                  FROM " . $this->table_name . " l
                  JOIN clientes c ON l.id_cliente = c.id
                  JOIN agentes a ON l.id_agente = a.id
                  ORDER BY l.id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }
}