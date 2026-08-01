<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Adicionar Produto</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Adicionar Produto</h1>

    <form action="action.php" method="POST">
        <input type="hidden" name="action" value="create">

        <label>Nome</label>
        <input type="text" name="nome" required>

        <label>Preço (€)</label>
        <input type="number" name="preco" step="0.01" min="0" required>

        <label>Stock</label>
        <input type="number" name="stock" min="0" required>

        <button type="submit" class="btn btn-add">Guardar</button>
        <a href="index.php" class="btn btn-cancel">Cancelar</a>
    </form>
</div>
</body>
</html>