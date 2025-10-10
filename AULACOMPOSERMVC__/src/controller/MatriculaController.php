<?php

include_once(__DIR__ . "/../model/Aluno.php");
include_once(__DIR__ . "/../model/Curso.php");

//Pega os parámetros que vieram na requisição get

$alunoNome = $_GET['nomealuno'];
$alunoCurso = $_GET['nomecurso'];

//Instanciar aluno & curso

$aPavlov = new Aluno(5566, $alunoNome);
$cursoDS = new Curso($alunoCurso);

$matricuça = new Matricula($aPavlov, $cursoDS);

//Salvar no banco de dados o objeto $matricula
var_dump($aPavlov);

?>