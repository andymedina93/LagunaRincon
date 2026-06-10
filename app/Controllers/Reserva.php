<?php

namespace App\Controllers;

use App\Models\ReservaModel;
use App\Models\CabanaModel;

class Reserva extends BaseController
{
    public function realizarReserva($cabana_id)
    {
        if (!session()->get('usuario_id')) return redirect()->to('login');

        $model = new CabanaModel();
        $cabana = $model->find($cabana_id);
        if (!$cabana) return redirect()->to('cabanas');

        $fechaEntrada = $this->request->getGet('desde');
        $fechaSalida  = $this->request->getGet('hasta');
        
        // Ahora usamos tu propia función para calcular el monto inicial
        $noches = 0;
        $totalPagar = 0;
        if ($fechaEntrada && $fechaSalida) {
            $noches = (new \DateTime($fechaEntrada))->diff(new \DateTime($fechaSalida))->days;
            $totalPagar = $this->calcularMonto($fechaEntrada, $fechaSalida, $cabana['precio']);
        }

        return view('reserva_form', [
            'cabana'       => $cabana,
            'fechaEntrada' => $fechaEntrada,
            'fechaSalida'  => $fechaSalida,
            'noches'       => $noches,
            'totalPagar'   => $totalPagar
        ]);
    }

    public function confirmarReserva()
    {
        if (!session()->get('usuario_id')) return redirect()->to('login');

        $data = $this->request->getPost(['cabana', 'fechaEntrada', 'fechaSalida', 'huespedes', 'medio_pago']);

        // Validación de datos...
        if (empty($data['fechaEntrada']) || empty($data['fechaSalida'])) {
             return redirect()->back()->with('error', 'Fechas inválidas.');
        }

        // Re-calculamos el monto usando TU función antes de insertar
        $precio = $this->obtenerPrecioCabana($data['cabana']);
        $monto = $this->calcularMonto($data['fechaEntrada'], $data['fechaSalida'], $precio);

        $reservaModel = new ReservaModel();
        
        // ... (verificación de disponibilidad) ...

        $reservaModel->insert([
            'fecha_entrada' => $data['fechaEntrada'],
            'fecha_salida'  => $data['fechaSalida'],
            'cantHuesped'   => $data['huespedes'],
            'monto'         => $monto, // Usamos el monto calculado
            'usuario_id'    => session()->get('usuario_id'),
            'cabana_id'     => $data['cabana'],
            'mediosPago_id' => $data['medio_pago'],
            'estado_id'     => ($data['medio_pago'] == 1) ? 3 : 1
        ]);

        return redirect()->to('cabanas')->with('success', 'Reserva realizada con éxito');
    }

    // TU FUNCIÓN ORIGINAL - ¡Es perfecta, no la borres!
    private function calcularMonto($fechaEntrada, $fechaSalida, $precio)
    {
        $f1 = new \DateTime($fechaEntrada);
        $f2 = new \DateTime($fechaSalida);
        $dias = $f1->diff($f2)->days;
        return $dias * $precio;
    }
    
    private function obtenerPrecioCabana($cabana_id)
    {
        $model = new CabanaModel();
        $cabana = $model->find($cabana_id);
        return $cabana ? $cabana['precio'] : 0;
    }


    public function misReservas()
    {
        $model = new ReservaModel();
        $usuario_id = session()->get('usuario_id');

        if (!$usuario_id) {
            return redirect()->to('login');
        }

        $reservas = $model
            ->select('reservas.*, cabanas.nombre as cabana_nombre')
            ->join('cabanas', 'cabanas.cabana_id = reservas.cabana_id')
            ->where('usuario_id', $usuario_id)
            ->findAll();

        return view('mis_reservas', [
            'reservas' => $reservas
        ]);
    }

    // ==========================================
    // MÉTODOS EXCLUSIVOS DE ADMINISTRACIÓN
    // ==========================================

    public function gestionarReservas()
    {
        // CONTROL DE SEGURIDAD MANUAL:
        if (!session()->get('usuario_id') || session()->get('tipoUsuario_id') != 1) {
            return redirect()->to('login')->with('error', 'Acceso denegado. Debe ser administrador.');
        }

        $model = new \App\Models\ReservaModel();

        $data['reservas'] = $model
            ->select('
                reservas.*,
                usuarios.nombre,
                cabanas.nombre AS cabana,
                estado.estado_nombre,
                medios_de_pagos.mediospago_nombre AS medio_pago
            ')
            ->join('usuarios', 'usuarios.usuario_id = reservas.usuario_id')
            ->join('cabanas', 'cabanas.cabana_id = reservas.cabana_id')
            ->join('estado', 'estado.estado_id = reservas.estado_id')
            ->join('medios_de_pagos', 'medios_de_pagos.mediosPago_id = reservas.mediosPago_id')
            ->findAll();

        return view('admin/gestionar_reservas', $data);
    }

    public function cambiarEstado($id, $estado)
    {
        // CONTROL DE SEGURIDAD MANUAL:
        if (!session()->get('usuario_id') || session()->get('tipoUsuario_id') != 1) {
            return redirect()->to('login')->with('error', 'Acceso denegado. Debe ser administrador.');
        }

        $model = new ReservaModel();
        $reserva = $model->find($id);

        if (!$reserva) {
            return redirect()->back()
                ->with('error', 'La reserva no existe.');
        }

        $model->update($id, [
            'estado_id' => $estado
        ]);

        return redirect()->back()
            ->with('success_estado', 'Estado actualizado correctamente.');
    }

    public function historialReservas()
    {
        // CONTROL DE SEGURIDAD MANUAL:
        if (!session()->get('usuario_id') || session()->get('tipoUsuario_id') != 1) {
            return redirect()->to('login')->with('error', 'Acceso denegado. Debe ser administrador.');
        }

        $model = new ReservaModel();

        $data['reservas'] = $model
            ->select('
                reservas.*,
                usuarios.nombre,
                cabanas.nombre AS cabana,
                estado.estado_nombre
            ')
            ->join('usuarios', 'usuarios.usuario_id = reservas.usuario_id')
            ->join('cabanas', 'cabanas.cabana_id = reservas.cabana_id')
            ->join('estado', 'estado.estado_id = reservas.estado_id')
            ->whereIn('reservas.estado_id', [2, 4]) // Cancelada y Finalizada
            ->orderBy('reservas.reserva_id', 'DESC')
            ->findAll();

        return view('admin/historial_reservas', $data);
    }
}