<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        return view('home');
    }

    // NUEVO: Método para mostrar la página Quiénes Somos
    public function quienesSomos()
    {
        return view('quienes_somos'); // Busca el archivo app/Views/quienes_somos.php
    }

    // NUEVO: Método para mostrar la página de Contacto
    public function contacto()
    {
        return view('contacto'); // Busca el archivo app/Views/contacto.php
    }
}