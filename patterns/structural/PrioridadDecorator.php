<?php
// patterns/structural/PrioridadDecorator.php

require_once 'LlamadaDecorator.php';

class PrioridadDecorator extends LlamadaDecorator {
    public function getDescripcion(): string {
        return $this->llamada->getDescripcion() . " + [PRIORIDAD ALTA]";
    }

    public function getCostoEstimado(): float {
        return $this->llamada->getCostoEstimado() + 0.25; 
    }
}