<?php
class Aluno {
    private string $nome;
    private string $disciplina;
    private array $notas;

    public function __construct($nome, $disciplina, $nota1, $nota2, $nota3) {
        $this->nome = $nome;
        $this->disciplina = $disciplina;
        $this->notas = [$nota1, $nota2, $nota3];
    }

    public function calcularMedia() {
        return array_sum($this->notas) / count($this->notas);
    }

    public function verificarStatus() {
        $media = $this->calcularMedia();
        if ($media >= 7) return "Aprovado";
        elseif ($media >= 5) return "Recuperação";
        else return "Reprovado";
    }

    public function exibir() {
        $media = $this->calcularMedia();
        return "
        <ul>
            <li>Aluno: {$this->nome}</li>
            <li>Disciplina: {$this->disciplina}</li>
            <li>Média: " . number_format($media, 1) . "</li>
            <li>Status: <strong>{$this->verificarStatus()}</strong></li>
        </ul>";
    }
}
?>
