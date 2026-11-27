<?php

use App\Controller\PersonajeController;
use view\VistaPersonaje;

spl_autoload_register(function (string $class): void {
    $path = 'src/' . str_replace('\\', '/', $class) . '.php';
    if (file_exists($path)) {
        require_once $path;
    }
});

$vista = new VistaPersonaje();
$controller = new PersonajeController($vista);
$controller->Datos();