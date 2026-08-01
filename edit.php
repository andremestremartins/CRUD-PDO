<?php
/** @var PDO $pdo */
require 'config.php';

if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$id = (int) $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM produtos WHERE id = :id");
$stmt->execute(['id' => $id]);
$produto = $stmt->fetch();

if (!$produto) {
    header('Location: index.php?msg=Produto não encontrado');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Editar Produto</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Editar Produto</h1>

    <form action="action.php" method="POST">
        <input type="hidden" name="action" value="update">
        <input type="hidden" name="id" value="<?= $produto['id'] ?>">

        <label>Nome</label>
        <input type="text" name="nome" value="<?= htmlspecialchars($produto['nome']) ?>" required>

        <label>Preço (€)</label>
        <input type="number" name="preco" step="0.01" min="0"
               value="<?= $produto['preco'] ?>" required>

        <label>Stock</label>
        <input type="number" name="stock" min="0"
               value="<?= $produto['stock'] ?>" required>

        <button type="submit" class="btn btn-edit">Atualizar</button>
        <a href="index.php" class="btn btn-cancel">Cancelar</a>
    </form>
</div>
</body>
</html>