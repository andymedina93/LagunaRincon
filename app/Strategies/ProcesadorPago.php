<?php

namespace App\Strategies;

class ProcesadorPago
{
    private MedioPagoStrategy $strategy;

    public function __construct(MedioPagoStrategy $strategy)
    {
        $this->strategy = $strategy;
    }

    public function ejecutar(float $monto): array
    {
        return $this->strategy->procesarPago($monto);
    }
}