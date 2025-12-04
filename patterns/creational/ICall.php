<?php
// patterns/creational/ICall.php

interface ICall {
    public function getTipo(): string;
    public function registrarEnLog(): string;
}