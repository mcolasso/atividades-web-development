<?php

require_once 'Aluno.php';

$aluno1 = new Aluno();
$aluno1->setNome("Wellington");
$aluno1->setAltura(1.83);
$aluno1->setPeso(107);
$aluno1->CalcularIMC();


echo "Nome: " . $aluno1->getNome() . "<br>";
echo "Peso: " . $aluno1->getPeso() . " kg<br>";
echo "IMC: " . $aluno1->CalcularIMC() . "<br>";
echo "Altura: " . $aluno1->getAltura();

?>