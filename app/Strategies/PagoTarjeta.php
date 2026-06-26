<?php

namespace App\Strategies;

class PagoTarjeta implements MedioPagoStrategy
{
    public function procesarPago(float $monto): array
    {
        return [
            'estado_id' => 2,
            'mensaje' => 'Pago con tarjeta aprobado'
        ];
    }
}