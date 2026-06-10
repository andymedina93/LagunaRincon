

<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-md-7">

            <div class="form-card bg-white p-5 shadow rounded-4">

                <h2 class="text-center mb-4 text-success fw-bold">
                    Registrar Cabaña
                </h2>

                <form action="<?= site_url('admin/guardar-cabana') ?>"
                      method="post" 
                      enctype="multipart/form-data">

                    <?= csrf_field() ?>

                    <div class="mb-3">

                        <label class="label-form">
                            Nombre
                        </label>

                        <input type="text"
                               name="nombre"
                               class="form-control"
                               required>

                    </div>

                    <div class="mb-3">

                        <label class="label-form">
                            Descripción
                        </label>

                        <textarea name="descripcion"
                                  class="form-control"
                                  rows="4"
                                  required></textarea>

                    </div>

                    <div class="row">

                        <div class="col-md-6 mb-3">

                            <label class="label-form">
                                Precio
                            </label>

                            <input type="number"
                                   name="precio"
                                   class="form-control"
                                   required>

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="label-form">
                                Capacidad
                            </label>

                            <select name="capacidad_id"
                                    class="form-select">

                                <option value="1">
                                    2 Personas
                                </option>

                                <option value="2">
                                    4 Personas
                                </option>

                                <option value="3">
                                    6 Personas
                                </option>

                            </select>

                        </div>

                    </div>

                    
                    <div class="mb-4">

                        <label class="label-form">
                            Imagen
                        </label>

                        <input type="file"
                               name="imagen"
                               class="form-control"
                               required>

                    </div>

                    <button type="submit"
                            class="btn btn-success w-100 py-2 fw-bold">

                        Guardar Cabaña

                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

<?= $this->endSection() ?>