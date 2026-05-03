<?php

class Nodo
{
    public $valor;
    public $hijos = [];

    public function __construct($valor)
    {
        $this->valor = $valor;
    }

    public function agregarHijo($nodo)
    {
        $this->hijos[] = $nodo;
    }
}