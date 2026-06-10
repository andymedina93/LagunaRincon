<?php

namespace App\Controllers;

use App\Models\UsuarioModel;

class Auth extends BaseController
{
    public function login()
    {
        return view('login');
    }

    public function registro()
    {
        return view('registro');
    }

    public function guardarUsuario()
    {
        $model = new UsuarioModel();

        $nombre = trim($this->request->getPost('nombre'));
        $apellido = trim($this->request->getPost('apellido'));
        $usuario = trim($this->request->getPost('usuario'));
        $email = trim($this->request->getPost('email'));
        $pass = $this->request->getPost('password');

        // Primera letra en mayúscula
        $nombre = ucwords(strtolower($nombre));
        $apellido = ucwords(strtolower($apellido));

        // 1. Campos obligatorios
        if (
            empty($nombre) ||
            empty($apellido) ||
            empty($usuario) ||
            empty($email) ||
            empty($pass)
        ) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Debe completar todos los campos.');
        }

        // 2. NUEVO: Evitar espacios en blanco en el Nombre de Usuario
        // \s busca cualquier tipo de espacio (espacio común, tabulaciones, etc.)
        if (preg_match('/\s/', $usuario)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'El nombre de usuario no puede contener espacios en blanco.');
        }

        // 3. NUEVO: Evitar espacios en blanco en la Contraseña
        if (preg_match('/\s/', $pass)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'La contraseña no puede contener espacios en blanco.');
        }

        // 4. Longitud de contraseña
        if (strlen($pass) < 6 || strlen($pass) > 12) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'La contraseña debe tener entre 6 y 12 caracteres.');
        }

        // Email repetido
        if ($model->where('email', $email)->first()) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'El email ya está registrado.');
        }

        // Usuario repetido
        if ($model->where('usuario', $usuario)->first()) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'El nombre de usuario ya existe.');
        }

        $usuario_id = $model->insert([
            'nombre'         => $nombre,
            'apellido'       => $apellido,
            'usuario'        => $usuario,
            'email'          => $email,
            'contrasena'     => password_hash($pass, PASSWORD_DEFAULT),
            'tipoUsuario_id' => 2 // 2 = Huésped
        ]);

        session()->set([
            'usuario_id'     => $usuario_id,
            'nombre'         => $nombre,
            'apellido'       => $apellido,
            'usuario'        => $usuario,
            'email'          => $email,
            'tipoUsuario_id' => 2 // Guardamos el rol 2 en sesión tras registrarse
        ]);

        return redirect()->to('cabanas')
            ->with('success_registro', 'Usuario registrado correctamente.');
    }

    public function ValidarDatos()
    {
        $model = new UsuarioModel();

        $usuarioIngresado = trim($this->request->getPost('usuario'));
        $password = $this->request->getPost('password');

        $usuario = $model
            ->where('usuario', $usuarioIngresado)
            ->first();

        if (!$usuario) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Usuario o contraseña incorrectos.');
        }

        if (!password_verify($password, $usuario['contrasena'])) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Usuario o contraseña incorrectos.');
        }

        // Guardamos todos los datos del login, incluido el rol real de la BD
        session()->set([
            'usuario_id'     => $usuario['usuario_id'],
            'nombre'         => $usuario['nombre'],
            'apellido'       => $usuario['apellido'],
            'usuario'        => $usuario['usuario'],
            'email'          => $usuario['email'],
            'tipoUsuario_id' => $usuario['tipoUsuario_id'] // Rol clave de la base de datos
        ]);

        // Redirección condicional según el rol
        if ($usuario['tipoUsuario_id'] == 1) {
            return redirect()->to('admin/panel'); // Si es Admin, va directo al panel interno
        } else {
            return redirect()->to('cabanas');      // Si es Huésped, va al catálogo general
        }
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('login')
            ->with('auth_success', 'Sesión cerrada correctamente.');
    }
}