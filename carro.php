<?php
class Carro {
    private string $modelo;
    private string $combustivel;
    private float $tanque;
    private float $consumo;

    public function __construct($modelo, $combustivel, $tanque, $consumo) {
        $this->modelo = $modelo;
        $this->combustivel = $combustivel;
        $this->tanque = $tanque;
        $this->consumo = $consumo;
    }

    public function calcularAutonomia() {
        return $this->tanque * $this->consumo;
    }

    public function custoPorKm() {
        $precoComb = ($this->combustivel == "etanol") ? 4.00 : 5.50;
        return $precoComb / $this->consumo;
    }

    public function precisaRevisao($kmRodados) {
        return ($kmRodados >= 10000) ? "Sim, precisa de revisão" : "Ainda não precisa";
    }

    public function exibir($kmRodados) {
        return "
        <ul>
            <li>Modelo: {$this->modelo}</li>
            <li>Combustível: {$this->combustivel}</li>
            <li>Autonomia: " . number_format($this->calcularAutonomia(), 1) . " km</li>
            <li>Custo por km: R$ " . number_format($this->custoPorKm(), 2, ',', '.') . "</li>
            <li>Revisão: {$this->precisaRevisao($kmRodados)}</li>
        </ul>";
    }
}
?>
