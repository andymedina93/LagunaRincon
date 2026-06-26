<?php

namespace App\Strategies;

class PagoTransferencia implements MedioPagoStrategy
{
    public function procesarPago(float $monto): array
    {
        return [
            'estado_id' => 1,
            'mensaje' => 'Pendiente de transferencia'
        ];
    }
}