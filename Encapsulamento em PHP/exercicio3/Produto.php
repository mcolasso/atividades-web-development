<?php

class Produto
{
    private $nome;
    private $preco;
    private $estoque;

    public function __construct($nome, $preco, $estoque)
    {
        $this->nome = $nome;
        $this->preco = $preco;
        $this->estoque = $estoque;
    }

    public function getNome()
    {
        return $this->nome;
    }

    public function getPreco()
    {
        return $this->preco;
    }

    public function getEstoque()
    {
        return $this->estoque;
    }

    public function setNome($nome): void
    {
        $this->nome = $nome;
    }

    public function setPreco($preco): void
    {
        if ($preco >= 0) {
            $this->preco = $preco;
        } else {
            echo "Preço não pode ser menor que zero!!! ";
        }
    }

    public function setEstoque($estoque): void
    {
        if ($estoque >= 0) {
            $this->estoque = $estoque;
        } else {
            echo "Estoque número negativo!!! ";
        }
    }

    public function vender($quantidade): void
    {
        if ($quantidade <= $this->estoque) {
            $this->estoque -= $quantidade;
        } else {
            echo "Erro!!! Estoque insuficiente.";
        }
    }
}

?>