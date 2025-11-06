<?php require_once 'conversornoeda.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Conversor de Moeda</title></head>
<body>
<h2>Conversor de Moeda para Real</h2>
<form method="post">
    Valor: <input type="number" step="0.01" name="valor" required><br>
    Moeda (dolar/euro/iene): <input type="text" name="moeda" required><br>
    <button type="submit">Converter</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $c = new ConversorMoeda((float)$_POST["valor"], $_POST["moeda"]);
    echo "<h3>Resultado:</h3>";
    echo $c->exibir();
}
?>
</body>
</html>
