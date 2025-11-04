<?php
include 'db.php';
$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $titulo = $_POST['titulo'];
    $diretor = $_POST['diretor'];
    $ano = $_POST['ano_lancamento'];
    $sinopse = $_POST['sinopse'];
    $genero_id = $_POST['genero_id'];

    $sql = "INSERT INTO filmes (titulo, diretor, ano_lancamento, sinopse, genero_id) 
            VALUES (?, ?, ?, ?, ?)";
    
    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("ssisi", $titulo, $diretor, $ano, $sinopse, $genero_id);

    if ($stmt->execute()) {
        header("Location: index.php");
        exit();
    } else {
        $mensagem = "Erro ao adicionar filme: " . $stmt->error;
    }
    $stmt->close();
}

$generos_sql = "SELECT id, nome FROM generos ORDER BY nome";
$generos_resultado = $conexao->query($generos_sql);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Adicionar Filme</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Adicionar Novo Filme</h1>

        <nav>
            <a href="index.php">Listar Filmes</a>
            <a href="adicionar.php">Inserir Filme</a>
        </nav>

        <?php if (!empty($mensagem)): ?>
            <p style="color: red;"><?php echo $mensagem; ?></p>
        <?php endif; ?>

        <form action="adicionar.php" method="POST">
            <label for="titulo">Título:</label>
            <input type="text" name="titulo" id="titulo" required>

            <label for="diretor">Diretor:</label>
            <input type="text" name="diretor" id="diretor">

            <label for="ano_lancamento">Ano de Lançamento:</label>
            <input type="number" name="ano_lancamento" id="ano_lancamento" min="1800" max="2100">

            <label for="genero_id">Gênero:</label>
            <select name="genero_id" id="genero_id" required>
                <option value="">Selecione um gênero</option>
                <?php while($genero = $generos_resultado->fetch_assoc()): ?>
                    <option value="<?php echo $genero['id']; ?>">
                        <?php echo htmlspecialchars($genero['nome']); ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <label for="sinopse">Sinopse:</label>
            <textarea name="sinopse" id="sinopse" rows="4"></textarea>

            <button type="submit">Adicionar Filme</button>
        </form>
    </div>
</body>
</html>

<?php
$conexao->close();
?>