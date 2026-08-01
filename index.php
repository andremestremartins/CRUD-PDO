<?php
/** @var PDO $pdo */
require 'config.php';

$stmt = $pdo->query("SELECT * FROM produtos ORDER BY id DESC");
$produtos = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>CRUD Produtos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Lista de Produtos</h1>
    <a href="add.php" class="btn btn-add">+ Adicionar Produto</a>

    <?php if (isset($_GET['msg'])): ?>
        <div class="alert"><?= htmlspecialchars($_GET['msg']) ?></div>
    <?php endif; ?>

    <table>
        <thead>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Preço</th>
            <th>Stock</th>
            <th>Ações</th>
        </tr>
        </thead>
        <tbody>
        <?php if (count($produtos) === 0): ?>
            <tr>
                <td colspan="5">Nenhum produto encontrado.</td>
            </tr>
        <?php else: ?>
            <?php foreach ($produtos as $p): ?>
                <tr>
                    <td><?= $p['id'] ?></td>
                    <td><?= htmlspecialchars($p['nome']) ?></td>
                    <td><?= number_format($p['preco'], 2, ',', ' ') ?> €</td>
                    <td><?= $p['stock'] ?></td>
                    <td class="actions">
                        <a href="edit.php?id=<?= $p['id'] ?>" class="btn btn-edit">Editar</a>
                        <a href="action.php?delete=<?= $p['id'] ?>"
                           class="btn btn-delete"
                           onclick="return confirm('Tens a certeza que queres apagar?')">
                            Apagar
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>