<?php
class Produto {
    private string $nome;
    private int $quantidade;
    private float $valorUnitario;

    public function __construct($nome, $quantidade, $valorUnitario) {
        $this->nome = $nome;
        $this->quantidade = $quantidade;
        $this->valorUnitario = $valorUnitario;
    }

    public function entrada($qtd) {
        $this->quantidade += $qtd;
    }

    public function saida($qtd) {
        $this->quantidade -= $qtd;
    }

    public function valorTotal() {
        return $this->quantidade * $this->valorUnitario;
    }

    public function exibir() {
        return "
        <ul>
            <li>Produto: {$this->nome}</li>
            <li>Quantidade atual: {$this->quantidade}</li>
            <li>Valor unitário: R$ " . number_format($this->valorUnitario, 2, ',', '.') . "</li>
            <li>Valor total em estoque: R$ " . number_format($this->valorTotal(), 2, ',', '.') . "</li>
        </ul>";
    }
}
?>
