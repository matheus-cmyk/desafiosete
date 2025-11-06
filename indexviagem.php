<?php require_once 'viagem.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Viagem</title></head>
<body>
<h2>Cálculo de Viagem</h2>
<form method="post">
    Distância (km): <input type="number" step="0.1" name="distancia" required><br>
    Velocidade Média (km/h): <input type="number" step="0.1" name="velocidade" required><br>
    Consumo Médio (km/L): <input type="number" step="0.1" name="consumo" required><br>
    Preço do Litro: <input type="number" step="0.01" name="preco" required><br>
    <button type="submit">Calcular</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $v = new Viagem((float)$_POST["distancia"], (float)$_POST["velocidade"], (float)$_POST["consumo"]);
    echo "<h3>Resultado:</h3>";
    echo $v->exibir((float)$_POST["preco"]);
}
?>
</body>
</html>
