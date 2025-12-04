<?php
// patterns/behavioral/IState.php

interface IState {
    public function manejar(LlamadaContext $context);
    public function getEstadoNombre(): string;
}