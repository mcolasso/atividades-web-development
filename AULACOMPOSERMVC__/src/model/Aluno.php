<?php

require_once 'Pessoa.php';

class Aluno extends Pessoa
{

    private $rm;

    public function __construct($numeromatricula, $nome)
    {
        parent:: __construct($nome);
        $this->rm = $numeromatricula;
    }

    public function getRm()
    { 
        return $this->rm;
    }


}
