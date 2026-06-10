<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>LagunaRincon</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link class="text" rel="stylesheet" href="<?= base_url('assets/css/bootstrap.min.css') ?>">
    <link class="text" rel="stylesheet" href="<?= base_url('assets/css/styles.css') ?>">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm py-3 contextual-navbar">
  <div class="container">
    
    <a class="navbar-brand fw-bold text-uppercase tracking-wide" href="<?= site_url('/') ?>" style="letter-spacing: 1px;">
        🌲 Laguna Rincon
    </a>

    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto align-items-center">
            
          <?php if (!session()->get('usuario_id') || session()->get('tipoUsuario_id') != 1): ?>

    <li class="nav-item">
        <a href="<?= site_url('/') ?>" class="nav-link px-3 fw-medium">Inicio</a>
    </li>

    <li class="nav-item">
        <a href="<?= site_url('quienes-somos') ?>" class="nav-link px-3 fw-medium">Quiénes Somos</a>
    </li>

    <li class="nav-item">
        <a href="<?= site_url('contacto') ?>" class="nav-link px-3 fw-medium">Contacto</a>
    </li>

<?php endif; ?>

        <span class="navbar-text d-none d-lg-block mx-2 text-muted">|</span>

        <?php if (session()->get('usuario_id')): ?>

            <li class="nav-item">
                <span class="nav-link text-light me-2">
                 Hola, <strong class="text-success"><?= session()->get('nombre') ?></strong>
                </span>
            </li>

            <?php if (session()->get('tipoUsuario_id') == 1): ?>
                <li class="nav-item">
                    <a href="<?= site_url('admin/panel') ?>" class="btn btn-warning btn-sm px-3 fw-bold shadow-sm">Panel Admin</a>
                </li>
            <?php else: ?>
                <li class="nav-item">
                    <a href="<?= site_url('mis-reservas') ?>" class="nav-link px-3 fw-medium">Mis Reservas</a>
                </li>
            <?php endif; ?>

            <li class="nav-item">
                <a href="<?= site_url('logout') ?>" class="btn btn-outline-danger btn-sm ms-lg-3 px-3">
                    Cerrar sesión
                </a>
            </li>

        <?php else: ?>

            <li class="nav-item">
                <a href="<?= site_url('login') ?>" class="nav-link px-3 fw-medium">Iniciar sesión</a>
            </li>

            <li class="nav-item">
                <a href="<?= site_url('registro') ?>" class="btn btn-success btn-sm px-4 ms-lg-2 fw-bold shadow-sm rounded-pill">
                    Registrarse
                </a>
            </li>

        <?php endif; ?>

        </ul>
    </div>
  </div>
</nav>

<div class="container mt-5">