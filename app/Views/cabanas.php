<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<?php if (session()->getFlashdata('success')): ?>
<div class="modal fade" id="modalExitoReserva" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content text-center p-4">
        <h3 class="text-success">✅ ¡Reserva realizada!</h3>
        <p><?= session()->getFlashdata('success') ?></p>
    </div>
  </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var modalElement = document.getElementById('modalExitoReserva');
        var modal = new bootstrap.Modal(modalElement);
        modal.show();
    });
</script>
<?php endif; ?>

<?php if (session()->getFlashdata('success_registro')): ?>
<div class="modal fade" id="modalExitoRegistro" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content text-center p-4">
        <h3 class="text-primary">👤 ¡Cuenta Creada!</h3>
        <p><?= session()->getFlashdata('success_registro') ?></p>
    </div>
  </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var modalElement = document.getElementById('modalExitoRegistro');
        var modal = new bootstrap.Modal(modalElement);
        modal.show();
    });
</script>
<?php endif; ?>

<h2 class="text-center mb-4"> Nuestras Cabañas</h2>

<form method="get" action="<?= site_url('cabanas') ?>" class="mb-4">
    <div class="row g-2">

        <div class="col-md-4">
            <label>Fecha entrada</label>
            <input type="date" id="fechaEntrada" name="fechaEntrada" class="form-control"
                   min="<?= date('Y-m-d') ?>"
                   value="<?= $_GET['fechaEntrada'] ?? '' ?>" required>
        </div>

        <div class="col-md-4">
            <label>Fecha salida</label>
            <input type="date" id="fechaSalida" name="fechaSalida" class="form-control"
                   min="<?= date('Y-m-d') ?>"
                   value="<?= $_GET['fechaSalida'] ?? '' ?>" required>
        </div>

        <div class="col-md-4 d-flex align-items-end">
            <button class="btn btn-success w-100">
                Buscar disponibilidad
            </button>
        </div>

    </div>
</form>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-warning text-center">
        <?= session()->getFlashdata('error') ?>
    </div>
<?php endif; ?>

<?php if (!$busco): ?>
    <div class="alert alert-info text-center">
        Seleccioná fechas para ver cabañas disponibles
    </div>
<?php endif; ?>

<?php if ($busco): ?>

    <?php if (empty($cabanas)): ?>

        <div class="alert alert-danger text-center">
            No hay cabañas disponibles en esas fechas
        </div>

    <?php else: ?>

        <div class="row g-4">

            <?php foreach ($cabanas as $cabana): ?>

                <div class="col-md-4 d-flex">
                    <div class="card shadow w-100 h-100">

                        <img src="<?= base_url('uploads/'.$cabana['imagen'])  ?>" 
                             class="card-img-top img-cabana">

                        <div class="card-body d-flex flex-column">

                            <h5 class="card-title"><?= $cabana['nombre'] ?></h5>

                            <p class="card-text flex-grow-1">
                                <?= $cabana['descripcion'] ?>
                            </p>

                            <p class="fw-bold text-success fs-5">
                                $<?= $cabana['precio'] ?> / noche
                            </p>

                            <p class="text-muted">
                                Capacidad: <?= $cabana['capacidad_nombre'] ?>
                            </p>

                            <a href="<?= site_url('cabana/' . $cabana['cabana_id'] 
                                . '?fechaEntrada=' . ($_GET['fechaEntrada'] ?? '') 
                                . '&fechaSalida=' . ($_GET['fechaSalida'] ?? '')
                            ) ?>" 
                            class="btn btn-primary w-100 mt-2">
                              Ver detalle
                            </a>

                        </div>
                    </div>
                </div>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

<?php endif; ?>

<script>
    const entrada = document.getElementById('fechaEntrada');
    const salida = document.getElementById('fechaSalida');

    // Al cambiar la entrada, la salida no puede ser igual o anterior
    entrada.addEventListener('change', function() {
        if (this.value) {
            let fechaMinSalida = new Date(this.value);
            fechaMinSalida.setDate(fechaMinSalida.getDate() + 1);
            salida.min = fechaMinSalida.toISOString().split('T')[0];

            if (salida.value && salida.value <= this.value) {
                salida.value = '';
            }
        }
    });

    // Al cambiar la salida, la entrada no puede ser igual o posterior
    salida.addEventListener('change', function() {
        if (this.value) {
            let fechaMaxEntrada = new Date(this.value);
            fechaMaxEntrada.setDate(fechaMaxEntrada.getDate() - 1);
            entrada.max = fechaMaxEntrada.toISOString().split('T')[0];

            if (entrada.value && entrada.value >= this.value) {
                entrada.value = '';
            }
        }
    });
</script>

<?= $this->endSection() ?>