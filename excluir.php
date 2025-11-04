<?php
include 'db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "DELETE FROM filmes WHERE id = ?";
    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        // sucesso
    } else {
        // erro
    }
    
    $stmt->close();
}

$conexao->close();

header("Location: index.php");
exit();
?>