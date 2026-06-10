<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="container mt-5 mb-5">
    
    <div class="text-center mb-5 p-5 rounded-4 bg-pastel-green shadow-sm">
        <h1 class="fw-bold display-4 m-0">Nuestra Historia 🌲</h1>
        <p class="fs-5 mt-2 opacity-85 mb-0">Un rincón de paz diseñado para tu descanso</p>
    </div>

    <div class="row align-items-stretch g-4 mb-5">
        <div class="col-lg-6 d-flex">
            <div class="p-4 p-md-5 bg-pastel-cream rounded-4 border w-100 d-flex flex-column justify-content-center">
                <h3 class="fw-bold mb-3" style="color: #386641;">¿Quiénes Somos?</h3>
                <p class="text-pastel-dark fs-5 lh-base">
                    En <strong>Laguna Rincón</strong> nacimos con el firme propósito de conectar a las personas con la naturaleza, ofreciendo un refugio cómodo, cálido y privado alejado del ruido de la rutina urbana. 
                </p>
                <p class="text-pastel-dark fs-5 lh-base mb-0">
                    Comenzamos como un pequeño emprendimiento familiar y hoy nos enorgullece brindar una experiencia de hospedaje premium, cuidando cada detalle para que tu única preocupación sea disfrutar del paisaje y el aire puro.
                </p>
            </div>
        </div>
        
        <div class="col-lg-6 d-flex">
            <div class="p-4 p-md-5 bg-pastel-cream rounded-4 border w-100">
                <h4 class="fw-bold mb-4" style="color: #386641;">Nuestros Pilares</h4>
                
                <div class="card-pilar p-3 mb-3 shadow-sm d-flex flex-row align-items-start gap-3">
                    <span class="fs-2 p-2 rounded-3 bg-pastel-green">🏡</span>
                    <div>
                        <h5 class="fw-bold mb-1 text-pastel-dark">Hospitalidad Real</h5>
                        <p class="text-muted small mb-0">Atención personalizada y familiar para que te sientas en casa desde el primer minuto.</p>
                    </div>
                </div>

                <div class="card-pilar p-3 mb-3 shadow-sm d-flex flex-row align-items-start gap-3">
                    <span class="fs-2 p-2 rounded-3 bg-pastel-green">🌿</span>
                    <div>
                        <h5 class="fw-bold mb-1 text-pastel-dark">Compromiso Natural</h5>
                        <p class="text-muted small mb-0">Respetamos y cuidamos el entorno que nos rodea promoviendo el turismo sustentable.</p>
                    </div>
                </div>

                <div class="card-pilar p-3 shadow-sm d-flex flex-row align-items-start gap-3">
                    <span class="fs-2 p-2 rounded-3 bg-pastel-green">✨</span>
                    <div>
                        <h5 class="fw-bold mb-1 text-pastel-dark">Calidad Garantizada</h5>
                        <p class="text-muted small mb-0">Instalaciones impecables con todos los servicios necesarios para tu confort absoluto.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<?= $this->endSection() ?>