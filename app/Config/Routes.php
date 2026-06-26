<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ==========================================
// 1. RUTAS PÚBLICAS Y HOME
// ==========================================
$routes->get('/', 'Home::index');

// CABAÑAS (Vistas públicas)
$routes->get('cabanas', 'Cabana::consultarCabanas');
$routes->get('cabana/(:num)', 'Cabana::detallesCabana/$1');

// CAMBIO: Movimos Quiénes Somos y Contacto acá para que sean públicas
$routes->get('quienes-somos', 'Home::quienesSomos');
$routes->get('contacto', 'Home::contacto');


// ==========================================
// 2. RUTAS DE AUTENTICACIÓN (AUTH)
// ==========================================
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::ValidarDatos');
$routes->get('logout', 'Auth::logout');
$routes->get('registro', 'Auth::registro');
$routes->post('registro', 'Auth::guardarUsuario');


// ==========================================
// 3. RUTAS EXCLUSIVAS PARA HUÉSPEDES (Logueados)
// ==========================================
$routes->get('reservar/(:num)', 'Reserva::realizarReserva/$1'); 
$routes->post('reservar/confirmar', 'Reserva::confirmarReserva');
$routes->post('reservar/guardar', 'Reserva::guardarReserva');
$routes->get('mis-reservas', 'Reserva::misReservas');

$routes->get('mis-reservas/cancelar/(:num)', 'Reserva::cancelarMiReserva/$1');

$routes->post('cancelar-reserva-confirmar', 'Reserva::confirmarCancelacion');




// ==========================================
// 4. GRUPO PARA EL ADMINISTRADOR (Sin Filtros)
// ==========================================
$routes->group('admin', function($routes) {
    
    // Panel Principal
    $routes->get('panel', 'Cabana::paneladmin'); // URL: admin/panel

    // Gestión de Cabañas
    $routes->get('gestionar_cabanas', 'Cabana::gestionarCabanas');
    $routes->get('registrar-cabana', 'Cabana::registrarCabana');
    $routes->post('guardar-cabana', 'Cabana::guardarCabana');
    $routes->get('editar-cabana/(:num)', 'Cabana::editarCabana/$1');
    $routes->post('actualizar-cabana/(:num)', 'Cabana::actualizarCabana/$1');
    $routes->get('eliminar-cabana/(:num)', 'Cabana::eliminarCabana/$1');

    // Gestión de Reservas por el Admin
    $routes->get('gestionar-reservas', 'Reserva::gestionarReservas');
    $routes->get('aprobar-reserva/(:num)', 'Reserva::aprobarReserva/$1');
    $routes->get('rechazar-reserva/(:num)', 'Reserva::rechazarReserva/$1');
    $routes->get('reservas/cambiarEstado/(:num)/(:num)', 'Reserva::cambiarEstado/$1/$2');
    $routes->get('historial-reservas', 'Reserva::historialReservas');
    // app/Config/Routes.php
   
    // ... el resto de tus rutas admin
});