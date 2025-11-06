<?php
class Viagem {
    private float $distancia;
    private float $velocidadeMedia;
    private float $consumoMedio;

    public function __construct($distancia, $velocidadeMedia, $consumoMedio) {
        $this->distancia = $distancia;
        $this->velocidadeMedia = $velocidadeMedia;
        $this->consumoMedio = $consumoMedio;
    }

    public function calcularTempo() {
        return $this->distancia / $this->velocidadeMedia;
    }

    public function calcularCombustivel() {
        return $this->distancia / $this->consumoMedio;
    }

    public function calcularCusto($precoLitro) {
        return $this->calcularCombustivel() * $precoLitro;
    }

    public function exibir($precoLitro) {
        return "
        <ul>
            <li>Distância: {$this->distancia} km</li>
            <li>Tempo estimado: " . number_format($this->calcularTempo(), 1) . " h</li>
            <li>Combustível necessário: " . number_format($this->calcularCombustivel(), 2) . " L</li>
            <li>Custo total: R$ " . number_format($this->calcularCusto($precoLitro), 2, ',', '.') . "</li>
        </ul>";
    }
}
?>
