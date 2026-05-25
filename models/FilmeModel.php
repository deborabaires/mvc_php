<?php
class FilmeModel{
    private $conexao;

    public function __construct($conexao){
        $this->conexao = $conexao;
    }

    public function listarFilme(): void{

    }

    public function buscarFilme($id): void{

    }

    public function adicionarFilme($nome,$ano,$nota,$genero): void{

    }

    public function atualizarFilme($id,$nome,$ano,$nota,$genero): void{

    }

    public function deletarFilme($id): void{
        
    }

}