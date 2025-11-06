<?php require_once 'produto.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Produto</title></head>
<body>
<h2>Controle de Estoque</h2>
<form method="post">
    Nome: <input type="text" name="nome" required><br>
    Quantidade inicial: <input type="number" name="qtd" required><br>
    Valor unitário: <input type="number" step="0.01" name="valor" required><br>
    Entrada (+): <input type="number" name="entrada"><br>
    Saída (-): <input type="number" name="saida"><br>
    <button type="submit">Atualizar</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $p = new Produto($_POST["nome"], (int)$_POST["qtd"], (float)$_POST["valor"]);
    if (!empty($_POST["entrada"])) $p->entrada((int)$_POST["entrada"]);
    if (!empty($_POST["saida"])) $p->saida((int)$_POST["saida"]);
    echo "<h3>Resultado:</h3>";
    echo $p->exibir();
}
?>
</body>
</html>
