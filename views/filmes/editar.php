<h3>Cadastro de Filmes</h3>

<form action="<?= URL ?>/public/adicionar.php" method="post">
    <input type="hidden" name="id" id="id" value="<?= htmlspecialchars($filme['id']) ?? '' ?>"><br>
    <label for="nome">Nome:</label>
    <input type="text" name="nome" id="nome" value="<?= htmlspecialchars($filme['nome']) ?? '' ?>"><br>
    <label for="ano">Ano:</label>
    <input type="number" step="1" min="1888" max="2026" name="ano" id="ano" value="<?= htmlspecialchars($filme['ano']) ?? '' ?>"><br>
    <label for="nota">Nota:</label>
    <input type="number" name="nota" step="0.1" min="0" max="5" id="nota" value="<?= htmlspecialchars($filme['nota']) ?? '' ?>"><br>
    <label for="preco">Gênero:</label>
    <select name="genero" id="genero">
        <option value="acao">Ação</option>
        <option value="comedia">Comédia</option>
        <option value="drama">Drama</option>
        <option value="sci-fi">Ficção Científica</option>
        <option value="romance">Romance</option>
        <option value="suspense">Suspense</option>
        <option value="terror">Terror</option>
    </select>
    <input type="submit" value="Salvar">
</form>