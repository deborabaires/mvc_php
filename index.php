<?php
require_once 'config/config.php';
include 'config/conexao.php';
include CONTROLLER_PATH.'/FilmeController.php';
//include '../views/layouts/header.php';

$controller = new FilmeController($conexao);

// Roteamento básico
if (isset($_GET['action'])) {
    $action = $_GET['action'];
    $id = $_GET['id'] ?? null;

    switch ($action) {
        case 'adicionar':
            include VIEW_PATH.'/filmes/adicionar.html';
            break;

        case 'editar':
            if ($id) {
                $filme = $controller->buscar($id);
                include VIEW_PATH.'/filmes/editar.php';
            }
            break;

        case 'deletar':
            if ($id) {
                $controller->deletar($id);
                header("Location: /public/index.php?mensagem=Filme deletado com sucesso!");
                exit();
            }
            break;

        default:
            $filmes = $controller->listar();
            include VIEW_PATH.'/filmes/home.php';
            break;
    }
} else {
    $filmes = $controller->listar();
    include VIEW_PATH.'/filmes/home.php';
}

if (isset($_GET['mensagem'])) {
    echo '<script>alert(mensagem);</script>';
}
//include '../views/layouts/footer.php';