<?php

namespace Models;

class Grunts extends Personaje
{
    private int $granadaDePlasma;

    public function __construct(int $vida, int $ataque, int $defensa, int $granadaDePlasma)
    {
        parent::__construct($vida, $ataque, $defensa, "Grunts");
        $this->granadaDePlasma = $granadaDePlasma;
    }

    public function getGranadaDePlasma(): int
    {
        return $this->granadaDePlasma;
    }

    public function setGranadaDePlasma(int $granadaDePlasma): void
    {
        $this->granadaDePlasma = $granadaDePlasma;
    }

    public function mostrarInfo(): string
    {
        return parent::mostrarInfo() . " | Granada de Plasma: {$this->granadaDePlasma}";
    }
}