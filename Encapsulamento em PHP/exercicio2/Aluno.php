<?php

class Aluno
{
    private $nome;
    private $peso;
    private $altura;


    public function getNome()
    {
        return $this->nome;
    }

    public function setNome($nome)
    {
        $this->nome = $nome;
    }

    public function getPeso()
    {
        return $this->peso;  
    }

    public function setPeso($peso)
    {
        if ($peso >= 30) {
            $this->peso = $peso;
        } else {
            echo "Peso inválido!!!<br>"; 
        }
    }

    public function getAltura()
    {
        return $this->altura; 
    }

    public function setAltura($altura)
    {
        $this->altura = $altura;
    }

    public function CalcularIMC()
    {
    
        return $this->peso / ($this->altura * $this->altura);
    }
}

?>