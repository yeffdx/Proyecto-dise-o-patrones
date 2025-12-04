<?php
// patterns/structural/CallCenterFacade.php

// Requerir todos los componentes que simplificará
require_once 'models/Llamada.php';
require_once 'patterns/structural/EncuestaDecorator.php';
require_once 'patterns/structural/PrioridadDecorator.php';
require_once 'patterns/behavioral/ATENDIDA_State.php'; // Para forzar el estado

// PATRÓN ESTRUCTURAL: FACADE (Fachada)
class CallCenterFacade {
    private $llamadaModel;

    public function __construct() {
        $this->llamadaModel = new Llamada();
    }

    // Método simplificado para procesar una llamada, abstrayendo State y Decorator
    public function procesarLlamada(int $llamadaId, bool $requiereEncuesta = false): string {
        $this->llamadaModel->id = $llamadaId;
        
        // 1. Cargar y verificar llamada (CRUD)
        if (!$this->llamadaModel->readOne()) {
            return "Error: Llamada ID {$llamadaId} no encontrada.";
        }
        
        // 2. Inicializar State (Patrón State)
        $this->llamadaModel->initializeState();
        
        // 3. Forzar el cambio de estado (transición de PENDIENTE a ATENDIDA)
        // Esto automáticamente notificará a los observadores
        if ($this->llamadaModel->context->getEstadoActual() !== 'finalizada') {
             $this->llamadaModel->context->setState(new ATENDIDA_State()); 
        }
        
        // 4. Aplicar Decorator (Patrón Decorator)
        $llamadaDecorada = $this->llamadaModel;
        if ($requiereEncuesta) {
            $llamadaDecorada = new EncuestaDecorator($llamadaDecorada);
            // Si la llamada es del cliente 1, podemos decorarla con Prioridad también
            if ($this->llamadaModel->id_cliente === 1) {
                $llamadaDecorada = new PrioridadDecorator($llamadaDecorada);
            }
        }
        
        // 5. Retornar el resumen del objeto decorado
        $costoFinal = $llamadaDecorada->getCostoEstimado();
        $descripcionFinal = $llamadaDecorada->getDescripcion();
        
        return "El Facade procesó la Llamada ID {$llamadaId} y la marcó como ATENDIDA. Detalles: {$descripcionFinal} (Costo Final: \${$costoFinal})";
    }
}