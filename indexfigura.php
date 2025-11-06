<?php require_once 'Figura.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Figura Geométrica</title></head>
<body>
<h2>Cálculo da Área da Figura</h2>
<form method="post">
    Tipo de Figura (retangulo/circulo): <input type="text" name="tipo" required><br>
    Base ou Raio: <input type="number" step="0.01" name="valor1" required><br>
    Altura (apenas se for retângulo): <input type="number" step="0.01" name="valor2"><br>
    <button type="submit">Calcular</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $f = new Figura($_POST["tipo"], (float)$_POST["valor1"], (float)($_POST["valor2"] ?? null));
    echo "<h3>Resultado:</h3>";
    echo $f->exibir();
}
?>
</body>
</html>
