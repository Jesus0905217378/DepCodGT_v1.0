<?php

require_once "Token.php";
require_once "TokenType.php";

class Lexer
{
    private $codigo;

    private $reservadas = [
        "Guatemala","Peten","Jalapa","Zacapa","Izabal",
        "Chiquimula","Jutiapa","Escuintla","Quiche",
        "Huehuetenango","AltaVerapaz","BajaVerapaz",
        "Retalhuleu","Suchitepequez","Totonicapan"
    ];

    public function __construct($codigo)
    {
        $this->codigo = $codigo;
    }

    public function analizar()
    {
        $tokens = [];
        $lineas = explode("\n", $this->codigo);

        foreach ($lineas as $numLinea => $lineaTexto)
        {
            $columna = 1;

            preg_match_all('/(\s+|:=|==|!=|[(){};+\-*\/<>])/', $lineaTexto, $matches, PREG_OFFSET_CAPTURE);

            $partes = preg_split('/(\s+|:=|==|!=|[(){};+\-*\/<>])/', $lineaTexto, -1, PREG_SPLIT_DELIM_CAPTURE);

            foreach ($partes as $parte)
            {
                if (trim($parte) === "")
                {
                    $columna += strlen($parte);
                    continue;
                }

                $tokens[] = $this->clasificarToken($parte, $numLinea + 1, $columna);
                $columna += strlen($parte);
            }
        }

        return $tokens;
    }

    private function clasificarToken($palabra, $linea, $columna)
    {
        if (in_array($palabra, $this->reservadas))
            return new Token(TokenType::RESERVADA, $palabra, $linea, $columna);

        if (preg_match('/^\d+$/', $palabra))
            return new Token(TokenType::NUMERO, $palabra, $linea, $columna);

        if (preg_match('/^".*"$/', $palabra))
            return new Token(TokenType::CADENA, $palabra, $linea, $columna);

        if (preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/', $palabra))
            return new Token(TokenType::IDENTIFICADOR, $palabra, $linea, $columna);

        if ($palabra === ":=")
            return new Token(TokenType::ASIGNACION, $palabra, $linea, $columna);

        if (preg_match('/^[+\-*\/<>]=?|==|!=$/', $palabra))
            return new Token(TokenType::OPERADOR, $palabra, $linea, $columna);

        if (preg_match('/^[(){};]$/', $palabra))
            return new Token(TokenType::SIMBOLO, $palabra, $linea, $columna);

        return new Token(TokenType::ERROR, $palabra, $linea, $columna);
    }
}