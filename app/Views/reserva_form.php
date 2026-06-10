<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="container mt-5">
    <h2>Reservar <?= esc($cabana['nombre']) ?></h2>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <form action="<?= site_url('reservar/confirmar') ?>" method="post">
        <?= csrf_field() ?>
        
        <input type="hidden" name="cabana" value="<?= $cabana['cabana_id'] ?>">
        <input type="hidden" name="fechaEntrada" value="<?= $fechaEntrada ?>">
        <input type="hidden" name="fechaSalida" value="<?= $fechaSalida ?>">
        <input type="hidden" name="huespedes" value="<?= $cabana['capacidad_id'] ?>">

        <div class="mb-3">
            <label>Nombre</label>
            <input type="text" class="form-control" value="<?= session()->get('nombre') . ' ' . session()->get('apellido') ?>" readonly>
        </div>

        <div class="alert alert-info">
            <p><strong>Noches:</strong> <?= $noches ?> noches</p>
            <p><strong>Total a pagar:</strong> $<?= number_format($totalPagar, 2) ?></p>
        </div>
        <input type="hidden" name="monto_total" value="<?= $totalPagar ?>">

        <div class="mb-3">
            <label>Capacidad máxima</label>
            <input type="text" class="form-control" 
                   value="<?= ($cabana['capacidad_id'] == 1) ? '2 Personas' : (($cabana['capacidad_id'] == 2) ? '4 Personas' : '6 Personas') ?>" 
                   readonly>
        </div>

        <div class="mb-3">
            <label>Medio de pago</label>
            <select name="medio_pago" class="form-control" required>
                <option value="">Seleccionar...</option>
                <option value="1">Efectivo</option>
                <option value="2">Tarjeta</option>
                <option value="3">Transferencia</option>
                <option value="4">Mercado Pago</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success">Confirmar Reserva</button>
    </form>
</div>

<?= $this->endSection() ?>