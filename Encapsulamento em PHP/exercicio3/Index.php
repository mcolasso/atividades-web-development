<?php

require_once 'Produto.php';

$produto = new Produto("Camiseta", 59.90, 10);

echo "Produto: " . $produto->getNome() . "<br>";
echo "Preço: R$ " . $produto->getPreco() . "<br>";
echo "Estoque: " . $produto->getEstoque() . " unidades<br>";

$produto->vender(10);

echo "<br>Após a venda:<br>";
echo "Produto: " . $produto->getNome() . "<br>";
echo "Preço: R$ " . $produto->getPreco() . "<br>";
echo "Estoque: " . $produto->getEstoque() . " unidades<br>";

?>