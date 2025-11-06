<?php
class ConversorMoeda {
    private float $valor;
    private string $moeda;

    public function __construct($valor, $moeda) {
        $this->valor = $valor;
        $this->moeda = strtolower($moeda);
    }

    public function converter() {
        switch ($this->moeda) {
            case "dolar": return $this->valor * 5.70;
            case "euro": return $this->valor * 6.10;
            case "iene": return $this->valor * 0.039;
            default: return 0;
        }
    }

    public function exibir() {
        return "Valor em {$this->moeda}: " . number_format($this->valor, 2, ',', '.') .
               "<br>Convertido para Real: R$ " . number_format($this->converter(), 2, ',', '.');
    }
}
?>
