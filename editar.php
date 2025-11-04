<?php
include 'db.php';
$mensagem = "";
$filme = null;

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $titulo = $_POST['titulo'];
    $diretor = $_POST['diretor'];
    $ano = $_POST['ano_lancamento'];
    $sinopse = $_POST['sinopse'];
    $genero_id = $_POST['genero_id'];

    $sql = "UPDATE filmes 
            SET titulo = ?, diretor = ?, ano_lancamento = ?, sinopse = ?, genero_id = ?
            WHERE id = ?";
    
    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("ssisii", $titulo, $diretor, $ano, $sinopse, $genero_id, $id);

    if ($stmt->execute()) {
        header("Location: index.php");
        exit();
    } else {
        $mensagem = "Erro ao atualizar filme: " . $stmt->error;
    }
    $stmt->close();
}

$sql_filme = "SELECT * FROM filmes WHERE id = ?";
$stmt_filme = $conexao->prepare($sql_filme);
$stmt_filme->bind_param("i", $id);
$stmt_filme->execute();
$resultado_filme = $stmt_filme->get_result();

if ($resultado_filme->num_rows == 1) {
    $filme = $resultado_filme->fetch_assoc();
} else {
    header("Location: index.php");
    exit();
}
$stmt_filme->close();

$generos_sql = "SELECT id, nome FROM generos ORDER BY nome";
$generos_resultado = $conexao->query($generos_sql);

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Filme</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Editar Filme: <?php echo htmlspecialchars($filme['titulo']); ?></h1>

        <nav>
            <a href="index.php">Listar Filmes</a>
            <a href="adicionar.php">Inserir Filme</a>
        </nav>

        <?php if (!empty($mensagem)): ?>
            <p style="color: red;"><?php echo $mensagem; ?></p>
        <?php endif; ?>

        <form action="editar.php?id=<?php echo $filme['id']; ?>" method="POST">
            <label for="titulo">Título:</label>
            <input type="text" name="titulo" id="titulo" value="<?php echo htmlspecialchars($filme['titulo']); ?>" required>

            <label for="diretor">Diretor:</label>
            <input type="text" name="diretor" id="diretor" value="<?php echo htmlspecialchars($filme['diretor']); ?>">

            <label for="ano_lancamento">Ano de Lançamento:</label>
            <input type="number" name="ano_lancamento" id="ano_lancamento" value="<?php echo $filme['ano_lancamento']; ?>" min="1800" max="2100">

            <label for="genero_id">Gênero:</label>
            <select name="genero_id" id="genero_id" required>
                <option value="">Selecione um gênero</option>
                <?php while($genero = $generos_resultado->fetch_assoc()): ?>
                    <option value="<?php echo $genero['id']; ?>" 
                        <?php if($genero['id'] == $filme['genero_id']) echo 'selected'; ?>>
                        <?php echo htmlspecialchars($genero['nome']); ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <label for="sinopse">Sinopse:</label>
            <textarea name="sinopse" id="sinopse" rows="4"><?php echo htmlspecialchars($filme['sinopse']); ?></textarea>

            <button type="submit">Atualizar Filme</button>
        </form>
    </div>
</body>
</html>

<?php
$conexao->close();
?>