<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="container mt-5" style="max-width: 500px;">

    <h3 class="text-center mb-4">Registrarse 📝</h3>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <form method="post" action="<?= site_url('registro') ?>">

        <?= csrf_field() ?>

        <div class="mb-3">
            <label>Nombre</label>
            <input type="text" name="nombre" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Apellido</label>
            <input type="text" name="apellido" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Usuario</label>
            <input type="text" name="usuario" id="usuario" class="form-control" required>
            <div id="error-usuario" class="text-danger small mt-1" style="display:none;"></div>
        </div>

        <div class="mb-3">
            <label>Contraseña</label>
            <input type="password" name="password" id="password" class="form-control" required>
            <div id="error-password" class="text-danger small mt-1" style="display:none;"></div>
        </div>

        <button type="submit" id="btn-registrar" class="btn btn-success w-100">Registrarse</button>
    </form>

    <p class="text-center mt-3">
        ¿Ya tenés cuenta?
        <a href="<?= site_url('login') ?>">Iniciar sesión</a>
    </p>

</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const inputUsuario = document.getElementById('usuario');
    const inputPassword = document.getElementById('password');
    const errorUsuario = document.getElementById('error-usuario');
    const errorPassword = document.getElementById('error-password');
    const btnRegistrar = document.getElementById('btn-registrar');

    // Validación para el usuario (solo espacios vacíos)
    function validarUsuario() {
        if (/\s/.test(inputUsuario.value)) {
            errorUsuario.textContent = "No se permiten espacios en blanco.";
            errorUsuario.style.display = "block";
            inputUsuario.classList.add("is-invalid");
            return true; // Hay error
        } else {
            errorUsuario.textContent = "";
            errorUsuario.style.display = "none";
            inputUsuario.classList.remove("is-invalid");
            return false; // Todo bien
        }
    }

    // Validación para la contraseña (espacios + largo de 6 a 12)
    function validarPassword() {
        const largo = inputPassword.value.length;

        // Si está vacío no molesta con alertas todavía
        if (largo === 0) {
            errorPassword.textContent = "";
            errorPassword.style.display = "none";
            inputPassword.classList.remove("is-invalid");
            return false;
        }

        // 1. Controlar espacios en blanco
        if (/\s/.test(inputPassword.value)) {
            errorPassword.textContent = "La contraseña no puede contener espacios en blanco.";
            errorPassword.style.display = "block";
            inputPassword.classList.add("is-invalid");
            return true;
        }

        // 2. Controlar longitud mínima y máxima
        if (largo < 6 || largo > 12) {
            errorPassword.textContent = "La contraseña debe tener entre 6 y 12 caracteres (llevas " + largo + ").";
            errorPassword.style.display = "block";
            inputPassword.classList.add("is-invalid");
            return true;
        }

        // Todo bien
        errorPassword.textContent = "";
        errorPassword.style.display = "none";
        inputPassword.classList.remove("is-invalid");
        return false;
    }

    function controlarFormulario() {
        const usuarioError = validarUsuario();
        const passwordError = validarPassword();

        // Si cualquiera falla, bloqueamos el botón de registro
        if (usuarioError || passwordError) {
            btnRegistrar.disabled = true;
        } else {
            btnRegistrar.disabled = false;
        }
    }

    // Escucha en tiempo real cada cambio
    inputUsuario.addEventListener('input', controlarFormulario);
    inputPassword.addEventListener('input', controlarFormulario);
});
</script>

<?= $this->endSection() ?>