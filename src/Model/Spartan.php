<?php

namespace Models;

class Spartan extends Personaje
{
    private int $rifleDeAsalto;

    public function __construct(int $vida, int $ataque, int $defensa, int $rifleDeAsalto)
    {
        parent::__construct($vida, $ataque, $defensa, "Spartan");
        $this->rifleDeAsalto = $rifleDeAsalto;
    }

    public function getRifleDeAsalto(): int
    {
        return $this->rifleDeAsalto;
    }

    public function setRifleDeAsalto(int $rifleDeAsalto): void
    {
        $this->rifleDeAsalto = $rifleDeAsalto;
    }

    public function mostrarInfo(): string
    {
        return parent::mostrarInfo() . " | Rifle de Asalto: {$this->rifleDeAsalto}";
    }
}