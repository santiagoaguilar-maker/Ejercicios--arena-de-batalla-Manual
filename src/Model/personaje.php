<?php

namespace Models;

class Personaje
{
    protected int $vida;
    protected int $ataque;
    protected int $defensa;
    protected string $raza;

    public function __construct(int $vida, int $ataque, int $defensa, string $raza)
    {
        $this->vida = $vida;
        $this->ataque = $ataque;
        $this->defensa = $defensa;
        $this->raza = $raza;
    }

    public function getVida(): int { return $this->vida; }
    public function getAtaque(): int { return $this->ataque; }
    public function getDefensa(): int { return $this->defensa; }
    public function getRaza(): string { return $this->raza; }

    public function setVida(int $vida): void { $this->vida = $vida; }
    public function setAtaque(int $ataque): void { $this->ataque = $ataque; }
    public function setDefensa(int $defensa): void { $this->defensa = $defensa; }
    public function setRaza(string $raza): void { $this->raza = $raza; }

    public function mostrarInfo(): string
    {
        return "Raza: {$this->raza} | Vida: {$this->vida} | Ataque: {$this->ataque} | Defensa: {$this->defensa}";
    }
}