<?php
// patterns/creational/LlamadaNormal.php

require_once 'ICall.php';

class LlamadaNormal implements ICall {
    private $clienteNombre;
    
    public function __construct(string $clienteNombre) {
        $this->clienteNombre = $clienteNombre;
    }

    public function getTipo(): string {
        return "Llamada Normal";
    }
    
    public function registrarEnLog(): string {
        return "REGISTRO: Se ha creado una {$this->getTipo()} para el cliente {$this->clienteNombre}.";
    }
}

// Aquí se añadirían otros productos concretos como LlamadaDeSoporte, LlamadaDeVenta, etc.