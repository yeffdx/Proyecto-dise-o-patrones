<?php
// patterns/behavioral/FINALIZADA_State.php

require_once 'IState.php';

class FINALIZADA_State implements IState {
    public function manejar(LlamadaContext $context) {
        // Lógica posterior a la llamada (e.g., cierre de ticket, resumen)
        echo "Llamada finalizada. El ticket asociado se ha cerrado.\n";
    }

    public function getEstadoNombre(): string {
        return 'finalizada';
    }
}