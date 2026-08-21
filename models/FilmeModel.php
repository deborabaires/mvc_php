<?php
class FilmeModel
{
    private $conexao;

    public function __construct($conexao)
    {
        $this->conexao = $conexao;
    }

    public function listarFilmes()
    {
        $sql = "SELECT * FROM meus_filmes";
        return $this->conexao->query($sql);
    }

    public function buscarFilme($id)
    {
        $sql = "SELECT * FROM meus_filmes where id = $id";
        $result = $this->conexao->query($sql);

        if ($result->num_rows > 0) {
            return $result->fetch_assoc();
        }
    }

    public function adicionarFilme($nome, $ano, $nota, $genero)
    {
        $sql = "INSERT INTO meus_filmes(nome, ano, nota, genero) VALUES (?,?,?,?)";

        if ($stmt = $this->conexao->prepare($sql)) {
            $stmt->bind_param("sids", $nome, $ano, $nota, $genero);
            $stmt->execute();
            return true;
        } else {
            return false;
        }

    }

    public function atualizarFilme($id, $nome, $ano, $nota, $genero)
    {

    }

    public function deletarFilme($id): void
    {

    }

}