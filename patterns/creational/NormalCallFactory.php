<?php
// patterns/creational/NormalCallFactory.php

require_once 'LlamadaFactory.php';
require_once 'LlamadaNormal.php';

// CREADOR CONCRETO: Implementa el Factory Method para devolver un producto concreto
class NormalCallFactory extends LlamadaFactory {
    
    // Implementación del FACTORY METHOD: devuelve la LlamadaNormal
    public function createCall(string $clienteNombre): ICall {
        return new LlamadaNormal($clienteNombre);
    }
}

// Uso de ejemplo:
/*
$factory = new NormalCallFactory();
echo $factory->iniciarRegistro("Juan Perez"); 
// Output: "REGISTRO: Se ha creado una Llamada Normal para el cliente Juan Perez."
*/