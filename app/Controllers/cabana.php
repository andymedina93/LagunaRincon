<?php

namespace App\Controllers;

use App\Models\CabanaModel;
use App\Models\UsuarioModel;

class Cabana extends BaseController
{
    // Método público: Cualquier visitante puede buscar cabañas
    public function consultarCabanas()
    {
        $model = new CabanaModel();

        $fechaEntrada = $this->request->getGet('fechaEntrada');
        $fechaSalida  = $this->request->getGet('fechaSalida');

        $cabanas = [];
        $busco = false;

        if ($fechaEntrada && $fechaSalida) {
            $busco = true;

            $cabanas = $model
                ->select('cabanas.*, capacidad.capacidad_nombre')
                ->join(
                    'capacidad',
                    'capacidad.capacidad_id = cabanas.capacidad_id'
                )
                ->where("
                    cabanas.cabana_id NOT IN (
                        SELECT r.cabana_id
                        FROM reservas r
                        WHERE r.estado_id IN (1,3)
                        AND (
                            r.fecha_entrada <= '$fechaSalida'
                            AND r.fecha_salida >= '$fechaEntrada'
                        )
                    )
                ")
                ->findAll();
        }

        return view('cabanas', [
            'cabanas' => $cabanas,
            'busco'   => $busco
        ]);
    }

    // Método protegido: Solo administradores
    public function registrarCabana()
    {
        if (!session()->get('usuario_id') || session()->get('tipoUsuario_id') != 1) {
            return redirect()->to('login')->with('error', 'Acceso denegado. Debe ser administrador.');
        }

        return view('admin/cargar_cabanas');
    }

    // Método protegido: Solo administradores
    public function paneladmin()
    {
        if (!session()->get('usuario_id') || session()->get('tipoUsuario_id') != 1) {
            return redirect()->to('login')->with('error', 'Acceso denegado. Debe ser administrador.');
        }

        return view('admin/panel_admin');
    }

    // Método protegido: Solo administradores
   // app/Controllers/Cabana.php
public function guardarCabana()
{
    $file = $this->request->getFile('imagen');

    if ($file->isValid() && !$file->hasMoved()) {
        $newName = $file->getRandomName(); // Nombre aleatorio para no repetir
        $file->move('uploads', $newName);
    }

    $data = [
        'nombre'       => $this->request->getPost('nombre'),
        'descripcion'  => $this->request->getPost('descripcion'),
        'precio'       => $this->request->getPost('precio'),
        'capacidad_id' => $this->request->getPost('capacidad_id'),
        'estado_id'    => $this->request->getPost('estado_id'),
        'imagen'       => $newName ?? 'default.jpg'
    ];

    $cabanaModel = new \App\Models\CabanaModel();
    $cabanaModel->insert($data);

    return redirect()->to(site_url('admin/gestionar_cabanas'))->with('mensaje', 'Cabaña registrada correctamente');
}
    // Método protegido: Solo administradores
    public function gestionarCabanas()
    {
        if (!session()->get('usuario_id') || session()->get('tipoUsuario_id') != 1) {
            return redirect()->to('login')->with('error', 'Acceso denegado. Debe ser administrador.');
        }

        $model = new CabanaModel();

        $data['cabanas'] = $model
            ->select('cabanas.*, capacidad.capacidad_nombre')
            ->join('capacidad', 'capacidad.capacidad_id = cabanas.capacidad_id')
            ->findAll();

        return view('admin/gestionar_cabanas', $data);
    }

    // Método protegido: Solo administradores
    public function eliminarCabana($id)
    {
        if (!session()->get('usuario_id') || session()->get('tipoUsuario_id') != 1) {
            return redirect()->to('login')->with('error', 'Acceso denegado. Debe ser administrador.');
        }

        $model = new CabanaModel();
        $model->delete($id);

        return redirect()->to('admin/gestionar_cabanas')
                         ->with('success_cabana_delete', 'Cabaña eliminada correctamente.');
    }

    // Método protegido: Solo administradores
    public function editarCabana($id)
    {
        if (!session()->get('usuario_id') || session()->get('tipoUsuario_id') != 1) {
            return redirect()->to('login')->with('error', 'Acceso denegado. Debe ser administrador.');
        }

        $model = new CabanaModel();
        $data['cabana'] = $model->find($id);

        return view('admin/editar_cabana', $data);
    }

    // Método protegido: Solo administradores
    public function actualizarCabana($id)
    {
        if (!session()->get('usuario_id') || session()->get('tipoUsuario_id') != 1) {
            return redirect()->to('login')->with('error', 'Acceso denegado. Debe ser administrador.');
        }

        $model = new CabanaModel();

        $datos = [
            'nombre'       => $this->request->getPost('nombre'),
            'descripcion'  => $this->request->getPost('descripcion'),
            'precio'       => $this->request->getPost('precio'),
            'capacidad_id' => $this->request->getPost('capacidad_id')
        ];

        $imagen = $this->request->getFile('imagen');
        if ($imagen && $imagen->isValid() && !$imagen->hasMoved()) {
            $nombreImagen = $imagen->getRandomName();
            $imagen->move('uploads/', $nombreImagen);
            $datos['imagen'] = $nombreImagen;
        }

        $model->update($id, $datos);

        return redirect()->to('admin/gestionar_cabanas')
                         ->with('success_admin', 'Cabaña actualizada correctamente.');
    }

    // Método público: Cualquier visitante puede ver los detalles de una cabaña
    public function detallesCabana($id)
    {
        $cabanaModel = new CabanaModel();
        $usuarioModel = new UsuarioModel();

        $cabana = $cabanaModel
            ->select('cabanas.*, capacidad.capacidad_nombre')
            ->join('capacidad', 'capacidad.capacidad_id = cabanas.capacidad_id')
            ->find($id);

        $usuario = $usuarioModel->find(session()->get('usuario_id'));

        return view('detallesCabana', [
            'cabana'       => $cabana,
            'usuario'      => $usuario,
            'fechaEntrada' => $this->request->getGet('fechaEntrada'),
            'fechaSalida'  => $this->request->getGet('fechaSalida')
        ]);
    }
}