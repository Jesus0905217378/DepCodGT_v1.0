<?php

require_once "Nodo.php";
require_once "TokenType.php";

class Parser
{
    private $tokens;
    private $pos = 0;

    public function __construct($tokens)
    {
        $this->tokens = $tokens;
    }

    private function actual()
    {
        return $this->tokens[$this->pos] ?? null;
    }

    private function avanzar()
    {
        $this->pos++;
    }

    private function match($valor)
    {
        if ($this->actual() && $this->actual()->valor == $valor) {
            $this->avanzar();
            return true;
        }
        return false;
    }

    public function parse()
    {
        $raiz = new Nodo("PROGRAMA");

        if ($this->match("Guatemala")) {
            $raiz->agregarHijo(new Nodo("Guatemala"));

            while ($this->actual() && $this->actual()->valor != "Peten") {
                $raiz->agregarHijo($this->instruccion());
            }

            if ($this->match("Peten")) {
                $raiz->agregarHijo(new Nodo("Peten"));
            }
        }

        return $raiz;
    }

    private function instruccion()
    {
        $token = $this->actual();

        if (!$token) return new Nodo("VACIO");

        // Declaración
        if ($token->valor == "Jalapa") {
            $this->avanzar();

            $nodo = new Nodo("DECLARACION");

            $id = $this->actual();
            $this->avanzar();

            $nodo->agregarHijo(new Nodo("ID: " . $id->valor));

            if ($this->match(":=")) {
                $nodo->agregarHijo(new Nodo(":="));
            }

            $valor = $this->actual();
            $this->avanzar();

            $nodo->agregarHijo(new Nodo("VALOR: " . $valor->valor));

            $this->match(";");

            return $nodo;
        }

        // Imprimir
        if ($token->valor == "Zacapa") {
            $this->avanzar();

            $nodo = new Nodo("IMPRIMIR");

            $valor = $this->actual();
            $this->avanzar();

            $nodo->agregarHijo(new Nodo("VALOR: " . $valor->valor));

            $this->match(";");

            return $nodo;
        }

        // Si no reconoce
        $this->avanzar();
        return new Nodo("DESCONOCIDO");
    }
}