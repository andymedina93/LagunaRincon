<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="container-fluid py-4">

    <div class="row mb-4">
        <div class="col-md-12">
            <h1 class="fw-bold mb-3">
    Panel de Administración
</h1>


<p>
    Este módulo permite gestionar las cabañas, reservas e historial del sistema.
    Seleccione una de las opciones disponibles para comenzar.
</p>

        </div>
    </div>

    <div class="row">

        <div class="col-md-3 mb-4">
            <div class="card border-0 shadow rounded-4 h-100">
                <div class="card-body text-center p-4">
                    <h3 class="fw-bold text-success mb-3">
                        Cabañas
                    </h3>
                    <p>
                        Registrar nuevas cabañas y cargar información.
                    </p>
                    <a href="<?= site_url('admin/registrar-cabana') ?>" class="btn btn-success w-100">
                        Registrar 
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="card border-0 shadow rounded-4 h-100">
                <div class="card-body text-center p-4">
                    <h3 class="fw-bold text-primary mb-3">
                        Gestionar
                    </h3>
                    <p>
                        Modificar información de las cabañas.
                    </p>
                    <a href="<?= site_url('admin/gestionar_cabanas') ?>" class="btn btn-primary w-100">
                        Gestionar
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="card border-0 shadow rounded-4 h-100">
                <div class="card-body text-center p-4">
                    <h3 class="fw-bold text-warning mb-3">
                        Reservas
                    </h3>
                    <p>
                        Confirmar o cancelar alquileres.
                    </p>
                    <a href="<?= site_url('admin/gestionar-reservas') ?>" class="btn btn-warning w-100">
                        Gestionar Reservas
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="card border-0 shadow rounded-4 h-100">
                <div class="card-body text-center p-4">
                    <h3 class="fw-bold text-secondary mb-3">
                        Historial
                    </h3>
                    <p>
                        Consultar reservas finalizadas y canceladas.
                    </p>
                    <a href="<?= site_url('admin/historial-reservas') ?>" class="btn btn-secondary w-100">
                        Ver Historial
                    </a>
                </div>
            </div>
        </div>

    </div>

</div>

<?= $this->endSection() ?>