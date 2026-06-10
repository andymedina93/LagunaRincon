<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="hero d-flex align-items-center justify-content-center text-center" 
     style="background-image: url('<?= base_url('assets/img/fondo.jpg') ?>'); background-size: cover; background-position: center;">

    <div class="text-white">
        <h1 class="display-3 fw-bold mb-3">Laguna Rincon</h1>
        <p class="lead mb-4">Reservá tu cabaña ideal en plena naturaleza</p>
        <a href="<?= site_url('cabanas') ?>" class="btn btn-success btn-lg px-5 py-3 shadow me-3">
            Ver Cabañas
        </a>
    </div>

</div>

<?= $this->endSection() ?>