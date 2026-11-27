<?php

namespace Models;

class Brute extends Personaje
{
    private int $golpeDevastador;

    public function __construct(int $vida, int $ataque, int $defensa, int $golpeDevastador)
    {
        parent::__construct($vida, $ataque, $defensa, "Brute");
        $this->golpeDevastador = $golpeDevastador;
    }

    public function getGolpeDevastador(): int
    {
        return $this->golpeDevastador;
    }

    public function setGolpeDevastador(int $golpeDevastador): void
    {
        $this->golpeDevastador = $golpeDevastador;
    }

    public function mostrarInfo(): string
    {
        return parent::mostrarInfo() . " | Golpe Devastador: {$this->golpeDevastador}";
    }
}