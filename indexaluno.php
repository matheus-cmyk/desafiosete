<?php require_once 'aluno.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Aluno</title></head>
<body>
<h2>Informações do Aluno</h2>
<form method="post">
    Nome: <input type="text" name="nome" required><br>
    Disciplina: <input type="text" name="disciplina" required><br>
    Nota 1: <input type="number" step="0.1" name="n1" required><br>
    Nota 2: <input type="number" step="0.1" name="n2" required><br>
    Nota 3: <input type="number" step="0.1" name="n3" required><br>
    <button type="submit">Calcular</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $a = new Aluno($_POST["nome"], $_POST["disciplina"], $_POST["n1"], $_POST["n2"], $_POST["n3"]);
    echo "<h3>Resultado:</h3>";
    echo $a->exibir();
}
?>
</body>
</html>
