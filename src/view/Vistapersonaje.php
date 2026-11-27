<?php

namespace view;

use Models\Personaje;

class VistaPersonaje
{
    public function mostrarTitulo(string $titulo): void
    {
        echo PHP_EOL . "=== {$titulo} ===" . PHP_EOL;
    }

    public function mostrarSeparador(): void
    {
        echo str_repeat('-', 60) . PHP_EOL;
    }

    public function mostrarPersonaje(Personaje $personaje): void
    {
        echo $personaje->mostrarInfo() . PHP_EOL;
    }
}