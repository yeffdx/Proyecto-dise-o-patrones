<?php
// patterns/structural/LlamadaDecorator.php

require_once 'ILlamada.php';

// PATRÓN ESTRUCTURAL: DECORATOR (Clase Abstracta)
abstract class LlamadaDecorator implements ILlamada {
    // Referencia al objeto que se está decorando
    protected $llamada; 

    public function __construct(ILlamada $llamada) {
        $this->llamada = $llamada;
    }

    // Por defecto, los métodos simplemente delegan en el objeto base
    public function getDescripcion(): string {
        return $this->llamada->getDescripcion();
    }
    
    public function getCostoEstimado(): float {
        return $this->llamada->getCostoEstimado();
    }
}