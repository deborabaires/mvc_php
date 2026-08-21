<?php
require_once '../config/config.php';
include ROOT_PATH . '/config/conexao.php';
include CONTROLLER_PATH . '/FilmeController.php';

$nome = $_POST['nome'];
$ano = $_POST['ano'];
$nota = $_POST['nota'];
$genero = $_POST['genero'];

$controller = new FilmeController($conexao);
$controller->adicionar($nome, $ano, $nota, $genero);