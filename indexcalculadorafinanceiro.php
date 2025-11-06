<?php require_once 'CalculadoraFinanceira.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Calculadora Financeira</title></head>
<body>
<h2>Simulador de Juros Compostos</h2>
<form method="post">
    Valor Inicial: <input type="number" step="0.01" name="valor" required><br>
    Taxa de Juros (% ao mês): <input type="number" step="0.01" name="juros" required><br>
    Meses: <input type="number" name="meses" required><br>
    <button type="submit">Calcular</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $calc = new CalculadoraFinanceira((float)$_POST["valor"], (float)$_POST["juros"], (int)$_POST["meses"]);
    echo "<h3>Resultado:</h3>";
    echo $calc->exibir();
}
?>
</body>
</html>
