<?php

namespace Models;

class Sangheili extends Personaje
{
    private int $espadaDeEnergia;

    public function __construct(int $vida, int $ataque, int $defensa, int $espadaDeEnergia)
    {
        parent::__construct($vida, $ataque, $defensa, "Sangheili");
        $this->espadaDeEnergia = $espadaDeEnergia;
    }

    public function getEspadaDeEnergia(): int
    {
        return $this->espadaDeEnergia;
    }

    public function setEspadaDeEnergia(int $espadaDeEnergia): void
    {
        $this->espadaDeEnergia = $espadaDeEnergia;
    }

    public function mostrarInfo(): string
    {
        return parent::mostrarInfo() . " | Espada de Energía: {$this->espadaDeEnergia}";
    }
}