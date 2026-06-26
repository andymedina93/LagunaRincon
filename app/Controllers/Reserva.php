<?php

namespace App\Controllers;

use App\Models\ReservaModel;
use App\Models\CabanaModel;
use App\Strategies\PagoEfectivo;
use App\Strategies\PagoTransferencia;
use App\Strategies\ProcesadorPago;
use App\Strategies\PagoTarjeta;

class Reserva extends BaseController
{
    public function realizarReserva($cabana_id)
{
    if (!session()->get('usuario_id')) {
        return redirect()->to('login');
    }

    $db = \Config\Database::connect();

    $query = $db->query(
        "CALL sp_detalle_cabana(?)",
        [$cabana_id]
    );

    $cabana = $query->getRowArray();

    if (!$cabana) {
        return redirect()->to('cabanas');
    }

    $fechaEntrada = $this->request->getGet('desde');
    $fechaSalida  = $this->request->getGet('hasta');

    $noches = 0;
    $totalPagar = 0;

    if ($fechaEntrada && $fechaSalida) {
        $noches = (new \DateTime($fechaEntrada))
            ->diff(new \DateTime($fechaSalida))
            ->days;

        $totalPagar = $this->calcularMonto(
            $fechaEntrada,
            $fechaSalida,
            $cabana['precio']
        );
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
    if (!session()->get('usuario_id')) {
        return redirect()->to('login');
    }

    $data = $this->request->getPost([
        'cabana',
        'fechaEntrada',
        'fechaSalida',
        'huespedes',
        'medio_pago'
    ]);

    if (empty($data['fechaEntrada']) || empty($data['fechaSalida'])) {
        return redirect()->back()
            ->with('error', 'Fechas inválidas.');
    }
$model = new CabanaModel();

$precio = $model->obtenerPrecio($data['cabana']);

    $monto = $this->calcularMonto(
        $data['fechaEntrada'],
        $data['fechaSalida'],
        $precio
    );

    switch ($data['medio_pago']) {

    case 1:
        $strategy = new PagoEfectivo();
        break;

    case 2:
        $strategy = new PagoTransferencia();
        break;

    case 3:
        $strategy = new PagoTarjeta();
        break;

    default:
        $strategy = new PagoTransferencia();
}
$procesador = new ProcesadorPago($strategy);

$resultado = $procesador->ejecutar($monto);

$estado = $resultado['estado_id'];

    $db = \Config\Database::connect();

    $db->query(
        "CALL sp_registrar_reserva(?,?,?,?,?,?,?,?)",
        [
            $data['fechaEntrada'],
            $data['fechaSalida'],
            $data['huespedes'],
            $monto,
            session()->get('usuario_id'),
            $data['cabana'],
            $data['medio_pago'],
            $estado
        ]
    );

    return redirect()->to('cabanas')
        ->with('success', 'Reserva realizada con éxito');
}

    // TU FUNCIÓN ORIGINAL - ¡Es perfecta, no la borres!
    private function calcularMonto($fechaEntrada, $fechaSalida, $precio)
    {
        $f1 = new \DateTime($fechaEntrada);
        $f2 = new \DateTime($fechaSalida);
        $dias = $f1->diff($f2)->days;
        return $dias * $precio;
    }
    
    

   public function misReservas()
{
    $usuario_id = session()->get('usuario_id');

    if (!$usuario_id) {
        return redirect()->to('login');
    }

    $db = \Config\Database::connect();

    $query = $db->query(
        "CALL sp_mis_reservas(?)",
        [$usuario_id]
    );

    $reservas = $query->getResultArray();

    return view('mis_reservas', [
        'reservas' => $reservas
    ]);
}
    // ==========================================
    // MÉTODOS EXCLUSIVOS DE ADMINISTRACIÓN
    // ==========================================

   public function gestionarReservas()
{
    if (!session()->get('usuario_id') || session()->get('tipoUsuario_id') != 1) {
        return redirect()->to('login')
            ->with('error', 'Acceso denegado. Debe ser administrador.');
    }

    $db = \Config\Database::connect();

    $query = $db->query("CALL sp_gestionar_reservas()");

    $data['reservas'] = $query->getResultArray();

    return view('admin/gestionar_reservas', $data);
}

    public function cambiarEstado($id, $estado)
{
    if (!session()->get('usuario_id') || session()->get('tipoUsuario_id') != 1) {
        return redirect()->to('login')
            ->with('error', 'Acceso denegado. Debe ser administrador.');
    }

    $model = new ReservaModel();
    $reserva = $model->find($id);

    if (!$reserva) {
        return redirect()->back()
            ->with('error', 'La reserva no existe.');
    }

    $db = \Config\Database::connect();

    $db->query(
        "CALL sp_cambiar_estado_reserva(?, ?)",
        [$id, $estado]
    );

    return redirect()->back()
        ->with('success_estado', 'Estado actualizado correctamente.');
}

   public function historialReservas()
{
    if (!session()->get('usuario_id') || session()->get('tipoUsuario_id') != 1) {
        return redirect()->to('login')
            ->with('error', 'Acceso denegado. Debe ser administrador.');
    }

    $db = \Config\Database::connect();

    $query = $db->query("CALL sp_historial_reservas()");

    $data['reservas'] = $query->getResultArray();

    return view('admin/historial_reservas', $data);
}
  public function cancelarMiReserva($id)
{
    if (!session()->get('usuario_id')) {
        return redirect()->to('login');
    }

    $model = new ReservaModel();

    $reserva = $model->find($id);

    if (!$reserva) {
        return redirect()->back()
            ->with('error', 'La reserva no existe.');
    }

    // Verificar que la reserva pertenece al usuario logueado
    if ($reserva['usuario_id'] != session()->get('usuario_id')) {
        return redirect()->back()
            ->with('error', 'No tiene permiso para cancelar esta reserva.');
    }

    $db = \Config\Database::connect();

    $db->query(
        "CALL sp_cambiar_estado_reserva(?, ?)",
        [$id, 2] // 2 = Cancelada
    );

    return redirect()->to('mis-reservas')
        ->with('success', 'Reserva cancelada correctamente.');
}
}