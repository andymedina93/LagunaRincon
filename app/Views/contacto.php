<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="container mt-5 mb-5">

    <div class="text-center mb-5 p-5 rounded-4 bg-pastel-blue shadow-sm">
        <h1 class="fw-bold display-4 m-0">Ponete en Contacto ✉️</h1>
        <p class="fs-5 mt-2 opacity-85 mb-0">¿Tenés dudas? Estamos para ayudarte en lo que necesites</p>
    </div>

    <div class="row g-4">
        
        <div class="col-lg-5">
            <div class="card border-0 p-4 h-100 shadow-sm bg-pastel-yellow" style="border-radius: 20px;">
                <h3 class="fw-bold mb-4">Información de Atención</h3>
                
                <div class="d-flex flex-column gap-3">
                    <div class="info-item shadow-sm text-dark">
                        <h6 class="fw-bold text-success text-uppercase small mb-1">📍 Ubicación</h6>
                        <p class="mb-0 small text-muted">Ruta Provincial 5, KM 12, Laguna Rincón</p>
                    </div>

                    <div class="info-item shadow-sm text-dark">
                        <h6 class="fw-bold text-success text-uppercase small mb-1">📞 WhatsApp</h6>
                        <p class="mb-0 small text-muted">+54 (379) 4123456</p>
                    </div>

                    <div class="info-item shadow-sm text-dark">
                        <h6 class="fw-bold text-success text-uppercase small mb-1">✉️ Correo Electrónico</h6>
                        <p class="mb-0 small text-muted">contacto@lagunarincon.com</p>
                    </div>

                    <div class="info-item shadow-sm text-dark">
                        <h6 class="fw-bold text-success text-uppercase small mb-1">⏰ Horarios</h6>
                        <p class="mb-0 small text-muted">Todos los días de 08:00 a 22:00 hs</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card shadow-sm border p-4 h-100" style="border-radius: 20px; background: #ffffff; border-color: #f1ece4 !important;">
                <h3 class="fw-bold text-dark mb-2">Envianos un mensaje</h3>
                <p class="text-muted small mb-4">Completá los campos y te responderemos a la brevedad.</p>

                <form class="form-pastel" onsubmit="event.preventDefault(); alert('¡Gracias! Tu mensaje simulado fue recibido con éxito.');">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-medium small text-secondary">Nombre completo</label>
                            <input type="text" class="form-control" placeholder="Ej: Juan Pérez" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium small text-secondary">Correo electrónico</label>
                            <input type="email" class="form-control" placeholder="juan@correo.com" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-medium small text-secondary">Asunto</label>
                            <input type="text" class="form-control" placeholder="Ej: Consulta sobre disponibilidad" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-medium small text-secondary">Mensaje</label>
                            <textarea class="form-control" rows="4" placeholder="Escribí tu mensaje acá..." required></textarea>
                        </div>
                        <div class="col-12 mt-4">
                            <button type="submit" class="btn btn-pastel-submit w-100 shadow-sm">
                                🚀 Enviar mensaje
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>

<?= $this->endSection() ?>