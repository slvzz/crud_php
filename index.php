<?php
include 'db.php';

$pesquisa = "";
if (isset($_GET['pesquisa'])) {
    $pesquisa = $_GET['pesquisa'];
}

$sql = "SELECT f.id, f.titulo, f.diretor, f.ano_lancamento, g.nome AS genero_nome
        FROM filmes f
        LEFT JOIN generos g ON f.genero_id = g.id";

if (!empty($pesquisa)) {
    $sql .= " WHERE f.titulo LIKE ?";
    $stmt = $conexao->prepare($sql);
    $termo_pesquisa = "%" . $pesquisa . "%";
    $stmt->bind_param("s", $termo_pesquisa);
} else {
    $stmt = $conexao->prepare($sql);
}

$stmt->execute();
$resultado = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>CRUD de Filmes</title>
    <link rel="stylesheet" href="style.css">
    <script>
        function confirmarExclusao(id) {
            if (confirm("Tem certeza que deseja excluir este filme?")) {
                window.location.href = 'excluir.php?id=' + id;
            }
        }
    </script>
</head>
<body>
    <div class="container">
        <h1>Catálogo de Filmes</h1>

        <nav>
            <a href="index.php">Listar Filmes</a>
            <a href="adicionar.php">Inserir Filme</a>
            </nav>

        <h2>Pesquisar Filmes</h2>
        <form action="index.php" method="GET">
            <input type="text" name="pesquisa" placeholder="Digite o título ou parte dele..." value="<?php echo htmlspecialchars($pesquisa); ?>">
            <button type="submit">Pesquisar</button>
        </form>

        <h2>Filmes Cadastrados</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Título</th>
                    <th>Diretor</th>
                    <th>Ano</th>
                    <th>Gênero</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($resultado->num_rows > 0): ?>
                    <?php while($filme = $resultado->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $filme['id']; ?></td>
                            <td><?php echo htmlspecialchars($filme['titulo']); ?></td>
                            <td><?php echo htmlspecialchars($filme['diretor']); ?></td>
                            <td><?php echo $filme['ano_lancamento']; ?></td>
                            <td><?php echo htmlspecialchars($filme['genero_nome']); ?></td>
                            <td class="acoes">
                                <a href="editar.php?id=<?php echo $filme['id']; ?>" class="editar">Editar</a>
                                <a href="#" onclick="confirmarExclusao(<?php echo $filme['id']; ?>)" class="excluir">Excluir</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6">Nenhum filme encontrado.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>

<?php
$stmt->close();
$conexao->close();
?>