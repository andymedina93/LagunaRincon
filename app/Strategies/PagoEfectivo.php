<?php

namespace App\Strategies;

class PagoEfectivo implements MedioPagoStrategy
{
    public function procesarPago(float $monto): array
    {
        return [
            'estado_id' => 3,
            'mensaje' => 'Pago en efectivo'
        ];
    }
}