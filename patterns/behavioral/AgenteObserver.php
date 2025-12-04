<?php
// patterns/behavioral/AgenteObserver.php

require_once 'IObserver.php';

class AgenteObserver implements IObserver {
    private $agenteId;

    public function __construct(int $id) {
        $this->agenteId = $id;
    }

    public function update(string $message) {
        // En una aplicación real, esto actualizaría una lista de tareas del agente.
        echo "[NOTIFICACION] Agente #{$this->agenteId} recibió alerta de llamada: {$message}\n";
    }
}