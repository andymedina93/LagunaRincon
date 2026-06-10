<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h3>Editar Cabaña</h3>
        </div>
        <div class="card-body">
            <form action="<?= site_url('admin/actualizar-cabana/'.$cabana['cabana_id']) ?>" 
                  method="post">

                <?= csrf_field() ?>

                <div class="mb-3">
                    <label>Nombre</label>
                    <input type="text" name="nombre" class="form-control" 
                           value="<?= esc($cabana['nombre']) ?>" required>
                </div>

                <div class="mb-3">
                    <label>Descripción</label>
                    <textarea name="descripcion" class="form-control" rows="4"><?= esc($cabana['descripcion']) ?></textarea>
                </div>

                <div class="mb-3">
                    <label>Precio</label>
                    <input type="number" name="precio" class="form-control" 
                           value="<?= esc($cabana['precio']) ?>" required>
                </div>

                <div class="mb-3">
                    <label>Capacidad</label>
                    <select name="capacidad_id" class="form-select">
                        <option value="1" <?= $cabana['capacidad_id'] == 1 ? 'selected' : '' ?>>2 Personas</option>
                        <option value="2" <?= $cabana['capacidad_id'] == 2 ? 'selected' : '' ?>>4 Personas</option>
                        <option value="3" <?= $cabana['capacidad_id'] == 3 ? 'selected' : '' ?>>6 Personas</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-success">
                    Guardar Cambios
                </button>

                <a href="<?= site_url('admin/gestionar_cabanas') ?>" class="btn btn-secondary">
                    Cancelar
                </a>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>