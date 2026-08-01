<?php
/** @var PDO $pdo */
require 'config.php';

// ========== CREATE ==========
if (isset($_POST['action']) && $_POST['action'] === 'create') {
    $nome  = trim($_POST['nome']);
    $preco = (float) $_POST['preco'];
    $stock = (int) $_POST['stock'];

    $stmt = $pdo->prepare("INSERT INTO produtos (nome, preco, stock) VALUES (:nome, :preco, :stock)");
    $stmt->execute([
        'nome'  => $nome,
        'preco' => $preco,
        'stock' => $stock
    ]);

    header('Location: index.php?msg=Produto adicionado com sucesso');
    exit;
}

// ========== UPDATE ==========
if (isset($_POST['action']) && $_POST['action'] === 'update') {
    $id    = (int) $_POST['id'];
    $nome  = trim($_POST['nome']);
    $preco = (float) $_POST['preco'];
    $stock = (int) $_POST['stock'];

    $stmt = $pdo->prepare("UPDATE produtos SET nome = :nome, preco = :preco, stock = :stock WHERE id = :id");
    $stmt->execute([
        'nome'  => $nome,
        'preco' => $preco,
        'stock' => $stock,
        'id'    => $id
    ]);

    header('Location: index.php?msg=Produto atualizado com sucesso');
    exit;
}

// ========== DELETE ==========
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];

    $stmt = $pdo->prepare("DELETE FROM produtos WHERE id = :id");
    $stmt->execute(['id' => $id]);

    header('Location: index.php?msg=Produto apagado com sucesso');
    exit;
}

// Se chegar aqui sem ação válida
header('Location: index.php');
exit;