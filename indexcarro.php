<?php require_once 'carro.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Carro</title></head>
<body>
<h2>Dados do Carro</h2>
<form method="post">
    Modelo: <input type="text" name="modelo" required><br>
    Combustível (etanol/gasolina): <input type="text" name="combustivel" required><br>
    Tanque (litros): <input type="number" step="0.1" name="tanque" required><br>
    Consumo (km/l): <input type="number" step="0.1" name="consumo" required><br>
    Km rodados: <input type="number" name="km" required><br>
    <button type="submit">Calcular</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $c = new Carro($_POST["modelo"], $_POST["combustivel"], (float)$_POST["tanque"], (float)$_POST["consumo"]);
    echo "<h3>Resultado:</h3>";
    echo $c->exibir((int)$_POST["km"]);
}
?>
</body>
</html>
