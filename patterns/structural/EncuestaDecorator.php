<?php
// patterns/structural/EncuestaDecorator.php

require_once 'LlamadaDecorator.php';

class EncuestaDecorator extends LlamadaDecorator {
    public function getDescripcion(): string {
        // Agrega la nueva característica a la descripción existente
        return $this->llamada->getDescripcion() . " + [Con Encuesta de Calidad]";
    }

    public function getCostoEstimado(): float {
        // Aumenta el costo total (simulación)
        return $this->llamada->getCostoEstimado() + 0.10; 
    }
}