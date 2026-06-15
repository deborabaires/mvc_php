<?php
class FilmeModel{
    private $conexao;

    public function __construct($conexao){
        $this->conexao = $conexao;
    }

    public function listarFilmes(){
        $sql = "SELECT * FROM meus_filmes";
        return $result = $this->conexao->query($sql);
    }

    public function buscarFilme($id){
        $sql = "SELECT * FROM meus_filmes where id = $id";
        $result = $this->conexao->query($sql);

        if ($result->num_rows > 0) {
            return $filme = $result->fetch_assoc();
        }
    }

    public function adicionarFilme($nome,$ano,$nota,$genero){

    }

    public function atualizarFilme($id,$nome,$ano,$nota,$genero){

    }

    public function deletarFilme($id):void{
        
    }

}