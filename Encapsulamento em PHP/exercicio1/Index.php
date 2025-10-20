<?php

require_once 'Pedido.php';

$pedido1 = new Pedido();
$pedido1->setSaborDoBolo("Chocolate");
$pedido1->setquantidade(10);
$pedido1->setValorUnitario(60);

$pedido1->calcularValor();

echo "<h3>Lista de pedidos: </h2><br>";
echo "O sabor do bolo é: {$pedido1->getSaborDoBolo()}, <br>";
echo "A quantidade do pedido é: {$pedido1->getQuantidade()} <br>";
echo "O valor unitário é: {$pedido1->getValorUnitario()} <br>";
echo "O valor total é de: {$pedido1->calcularValor()} ";

?>