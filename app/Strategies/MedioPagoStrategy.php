<?php

namespace App\Strategies;

interface MedioPagoStrategy
{
    public function procesarPago(float $monto): array;
}