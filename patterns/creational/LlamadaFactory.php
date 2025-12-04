<?php
// patterns/creational/LlamadaFactory.php

require_once 'ICall.php';

// CREADOR ABSTRACTO: Define el método de fábrica que las subclases implementarán
abstract class LlamadaFactory {
    
    // Este es el FACTORY METHOD: Subclases deciden qué producto crear.
    abstract public function createCall(string $clienteNombre): ICall;
    
    // Un método que usa el Factory Method para procesar la creación
    public function iniciarRegistro(string $clienteNombre): string {
        $call = $this->createCall($clienteNombre);
        return $call->registrarEnLog();
    }
}