<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<style>
    .img-detalle {
        max-height: 450px;
        width: 100%;
        object-fit: cover;
        border-radius: 16px;
    }
    .badge-detalle {
        background-color: #f8f9fa;
        color: #212529;
        font-weight: 500;
        font-size: 0.95rem;
        padding: 10px 16px;
        border-radius: 10px;
        border: 1px solid #dee2e6;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .sticky-card {
        position: sticky;
        top: 20px;
    }
</style>

<div class="container mt-5 mb-5">

    <div class="mb-4">
        <a href="<?= site_url('cabanas?fechaEntrada=' . ($fechaEntrada ?? '') . '&fechaSalida=' . ($fechaSalida ?? '')) ?>" class="text-decoration-none text-secondary fw-bold">
            ← Volver al listado
        </a>
    </div>

    <div class="row g-4">
        
        <div class="col-lg-8">
            <h1 class="fw-bold text-dark mb-3"><?= $cabana['nombre'] ?></h1>
            
            <div class="mb-4 shadow-sm">
                <img src="<?= base_url('uploads/'.$cabana['imagen']) ?>" class="img-fluid img-detalle" alt="<?= $cabana['nombre'] ?>">
            </div>

            <h4 class="fw-bold text-dark mb-3">Sobre este espacio</h4>
            <p class="text-muted fs-5 lh-base mb-4">
                <?= $cabana['descripcion'] ?>
            </p>

            <hr class="my-4 text-muted">

            <h4 class="fw-bold text-dark mb-3">¿Qué ofrece este lugar?</h4>
            <div class="row g-3">
                <div class="col-sm-6 col-md-4">
                    <div class="badge-detalle">🚿 Baño Propio</div>
                </div>
                <div class="col-sm-6 col-md-4">
                    <div class="badge-detalle">🔥 Agua Caliente</div>
                </div>
                <div class="col-sm-6 col-md-4">
                    <div class="badge-detalle">🍳 Cocina Equipada</div>
                </div>
                <div class="col-sm-6 col-md-4">
                    <div class="badge-detalle">📶 Wi-Fi Libre</div>
                </div>
                <div class="col-sm-6 col-md-4">
                    <div class="badge-detalle">❄️ Aire Acondicionado</div>
                </div>
                <div class="col-sm-6 col-md-4">
                    <div class="badge-detalle">📺 Smart TV</div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow border-0 p-4 sticky-card" style="border-radius: 16px; background-color: #ffffff;">
                
                <div class="mb-3">
                    <span class="text-muted small d-block">PRECIO POR NOCHE</span>
                    <span class="fw-bold text-success display-6">$<?= number_format($cabana['precio'], 0, ',', '.') ?></span>
                </div>

                <hr class="text-muted">

                <div class="mb-4">
                    <p class="mb-2 text-dark"><strong>Capacidad máxima:</strong> 👤 <?= $cabana['capacidad_nombre'] ?></p>
                    
                    <?php if ($fechaEntrada && $fechaSalida): ?>
                        <div class="bg-light p-3 rounded-3 mt-3 border">
                            <span class="text-secondary d-block small fw-bold text-uppercase">Tus Fechas Seleccionadas</span>
                            <div class="d-flex justify-content-between text-dark mt-1 small">
                                <span><strong>Entrada:</strong> <?= date('d/m/Y', strtotime($fechaEntrada)) ?></span>
                                <span><strong>Salida:</strong> <?= date('d/m/Y', strtotime($fechaSalida)) ?></span>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-warning py-2 px-3 small mt-2">
                            ⚠️ No seleccionaste fechas de estadía en el buscador.
                        </div>
                    <?php endif; ?>
                </div>

                <?php if (session()->get('usuario_id')): ?>
                    <a href="<?= site_url('reservar/' . $cabana['cabana_id'] 
                        . '?desde=' . $fechaEntrada 
                        . '&hasta=' . $fechaSalida) ?>" 
                        class="btn btn-success btn-lg w-100 fw-bold py-3 shadow-sm rounded-3">
                        ⚡ Reservar ahora
                    </a>
                <?php else: ?>
                    <a href="<?= site_url('login') ?>" class="btn btn-secondary btn-lg w-100 fw-bold py-3 rounded-3">
                        🔑 Iniciar sesión para reservar
                    </a>
                    <span class="text-muted text-center d-block small mt-2">Se requiere una cuenta para agendar</span>
                <?php endif; ?>

            </div>
        </div>

    </div>
</div>

<?= $this->endSection() ?>