<?php

class Aluno 
{
    public $nome;
    public $disciplinas;
    public $notas;

    public function __construct($nome)
    {
        $this->nome = $nome;
    }

    public function resposta(){
        return "O nome do aluno é: " . $this->nome;
    }
}