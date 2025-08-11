<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EXERCÍCIO 10</title>
</head>
<body>
    
<?php

$nota1 = 5;
$nota2 = 10;
$nota3 = 8;

$media = ($nota1 + $nota2) / $nota3;

if ( $media >= 7 ) {
    echo "O aluno foi aprovado com média " . $media;
} else {
    echo "O aluno foi reprovado! " . $media;
}


?>


</body>
</html>