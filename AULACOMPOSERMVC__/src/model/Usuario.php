<?php

require_once 'Pessoa.php';
class Usuario extends Pessoa
{

    private $nomedeLogin;

    public function getNomedeLogin()
    {
        return $this->nomedeLogin;
    }

  

}







?>