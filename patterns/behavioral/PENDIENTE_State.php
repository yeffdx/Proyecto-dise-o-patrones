<?php
// patterns/behavioral/PENDIENTE_State.php

require_once 'IState.php';
require_once 'ATENDIDA_State.php'; 

class PENDIENTE_State implements IState {
    public function manejar(LlamadaContext $context) {
        // Lógica de transición al inicio de la gestión
        echo "Llamada pendiente. Asignando agente y procediendo a atención...\n";
        $context->setState(new ATENDIDA_State());
    }

    public function getEstadoNombre(): string {
        return 'pendiente';
    }
}