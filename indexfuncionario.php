<?php require_once 'funcionario.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Funcionário</title></head>
<body>
<h2>Informações do Funcionário</h2>
<form method="post">
    Nome: <input type="text" name="nome" required><br>
    Cargo: <input type="text" name="cargo" required><br>
    Salário: <input type="number" step="0.01" name="salario" required><br>
    Carga horária semanal: <input type="number" name="carga" required><br>
    Bônus: <input type="number" step="0.01" name="bonus" required><br>
    Horas Extras: <input type="number" name="extras" required><br>
    <button type="submit">Calcular</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $f = new Funcionario($_POST["nome"], $_POST["cargo"], (float)$_POST["salario"], (int)$_POST["carga"]);
    echo "<h3>Resultado:</h3>";
    echo $f->exibirDetalhes((float)$_POST["bonus"], (int)$_POST["extras"]);
}
?>
</body>
</html>
