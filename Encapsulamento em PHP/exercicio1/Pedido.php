<?php

class Pedido
{
    private $saborDoBolo;
    private $quantidade;
    private $valorUnitario;

    public function getSaborDoBolo()
    {
        return $this->saborDoBolo;
    }

    public function setSaborDoBolo($saborDoBolo)
    {
        $this->saborDoBolo = $saborDoBolo;  
    }

    public function getQuantidade()
    {
        return $this->quantidade; 
    }

    public function setQuantidade($quantidade)
    {
        $this->quantidade = $quantidade;  
    }

    public function getValorUnitario()
    {
        return $this->valorUnitario;  
    }

    public function setValorUnitario($valorUnitario)
    {
        $this->valorUnitario = $valorUnitario;  
    }

    public function calcularValor()
    {
        return $this->valorUnitario * $this->quantidade;  
    }
}
?>