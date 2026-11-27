<?php

namespace Models\Controller;

use Models\Brute;
use Models\Grunts;
use Models\Sangheili;
use Models\Spartan;
use view\VistaPersonaje;

class PersonajeController
{
    private VistaPersonaje $vista;

    public function __construct(VistaPersonaje $vista)
    {
        $this->vista = $vista;
    }

    public function Datos(): void
    {
        $this->vista->mostrarTitulo("Demostración de POO - Personajes MVC");

        $personajes = [
            new Spartan(150, 40, 35, 100),
            new Sangheili(120, 45, 25, 200),
            new Brute(180, 50, 30, 100),
            new Grunts(100, 30, 15, 100),
        ];

        $this->vista->mostrarSeparador();

        foreach ($personajes as $personaje) {
            $this->vista->mostrarPersonaje($personaje);
        }

        $this->vista->mostrarSeparador();
    }
}