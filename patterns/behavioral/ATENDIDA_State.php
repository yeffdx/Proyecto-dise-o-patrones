<?php
// patterns/behavioral/ATENDIDA_State.php

require_once 'IState.php';
require_once 'FINALIZADA_State.php'; 

class ATENDIDA_State implements IState {
    public function manejar(LlamadaContext $context) {
        // Lógica durante la atención (e.g., grabar el tiempo de conversación)
        echo "Llamada en curso. El agente está interactuando con el cliente.\n";
        // La transición a FINALIZADA requiere una acción del usuario/agente
    }

    public function getEstadoNombre(): string {
        return 'atendida';
    }
}