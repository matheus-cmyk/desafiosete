<?php
class CalculadoraFinanceira {
    private float $valorInicial;
    private float $taxaJuros;
    private int $meses;

    public function __construct($valorInicial, $taxaJuros, $meses) {
        $this->valorInicial = $valorInicial;
        $this->taxaJuros = $taxaJuros / 100;
        $this->meses = $meses;
    }

    public function calcularMontante() {
        return $this->valorInicial * pow((1 + $this->taxaJuros), $this->meses);
    }

    public function calcularLucro() {
        return $this->calcularMontante() - $this->valorInicial;
    }

    public function exibir() {
        return "
        <ul>
            <li>Valor Inicial: R$ " . number_format($this->valorInicial, 2, ',', '.') . "</li>
            <li>Taxa de Juros: " . ($this->taxaJuros * 100) . "%</li>
            <li>Meses: {$this->meses}</li>
            <li>Montante Final: R$ " . number_format($this->calcularMontante(), 2, ',', '.') . "</li>
            <li>Lucro Obtido: R$ " . number_format($this->calcularLucro(), 2, ',', '.') . "</li>
        </ul>";
    }
}
?>
