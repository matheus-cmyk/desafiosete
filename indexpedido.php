<?php require_once 'pedido.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Pedido</title></head>
<body>
<h2>Dados do Pedido</h2>
<form method="post">
    Produto: <input type="text" name="produto" required><br>
    Quantidade: <input type="number" name="quantidade" required><br>
    Preço Unitário: <input type="number" step="0.01" name="preco" required><br>
    Tipo de Cliente (normal/premium): <input type="text" name="tipo" required><br>
    <button type="submit">Calcular</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $p = new Pedido($_POST["produto"], (int)$_POST["quantidade"], (float)$_POST["preco"], $_POST["tipo"]);
    echo "<h3>Resultado:</h3>";
    echo $p->exibir();
}
?>
</body>
</html>
