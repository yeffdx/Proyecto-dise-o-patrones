<?php
// patterns/behavioral/LlamadaContext.php

require_once 'core/Database.php'; 
require_once 'IState.php';
require_once 'Subject.php'; 

class LlamadaContext extends Subject { 
    private $state;
    private $id_llamada;
    private $db; 

    public function __construct(int $id_llamada, IState $initialState) {
        // Hereda el manejo de observers de Subject
        $this->id_llamada = $id_llamada;
        // Usa el Singleton para la conexión a BD
        $this->db = Database::getInstance()->getConnection(); 
        $this->state = $initialState;
    }

    // Cambia el estado (State) y Notifica el cambio (Observer)
    public function setState(IState $state) {
        echo "Cambiando estado de la llamada #{$this->id_llamada} a " . $state->getEstadoNombre() . "\n";
        $this->state = $state;
        
        $this->persistState($state->getEstadoNombre());
        
        // ¡Notificación a Observadores!
        $this->notify("La llamada #{$this->id_llamada} ha pasado a estado: " . $state->getEstadoNombre()); 
    }

    public function handle() {
        $this->state->manejar($this);
    }
    
    public function getEstadoActual(): string {
        return $this->state->getEstadoNombre();
    }

    // Actualiza la BD
    private function persistState(string $newStatus) {
        $sql = "UPDATE llamadas SET estado = ? WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$newStatus, $this->id_llamada]);
    }
}