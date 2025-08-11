<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8" />
    <title>Exercício 10</title>
</head>
<body>
    <?php
        $nota1 = 6;
        $nota2 = 7;
        $nota3 = 8;
        $media = ($nota1 + $nota2 + $nota3) / 3;

        if ($media >= 7) {
            echo "Aluno aprovado com média " . number_format($media, 2);
        } else {
            echo "Aluno reprovado com média " . number_format($media, 2);
        }
    ?>
</body>
</html>
