<?php

class Token
{
    public $tipo;
    public $valor;
    public $linea;
    public $columna;

    public function __construct($tipo, $valor, $linea, $columna)
    {
        $this->tipo = $tipo;
        $this->valor = $valor;
        $this->linea = $linea;
        $this->columna = $columna;
    }
}