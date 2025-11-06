<?php
class Figura {
    private string $tipo;
    private float $valor1;
    private ?float $valor2;

    public function __construct($tipo, $valor1, $valor2 = null) {
        $this->tipo = strtolower($tipo);
        $this->valor1 = $valor1;
        $this->valor2 = $valor2;
    }

    public function calcularArea() {
        switch ($this->tipo) {
            case "retangulo":
                return $this->valor1 * $this->valor2;
            case "circulo":
                return pi() * pow($this->valor1, 2);
            default:
                return 0;
        }
    }

    public function exibir() {
        return "
        <ul>
            <li>Figura: {$this->tipo}</li>
            <li>Área: " . number_format($this->calcularArea(), 2, ',', '.') . " unidades²</li>
        </ul>";
    }
}
?>
