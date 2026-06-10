<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2 class="fw-bold">
            Gestión de Cabañas
        </h2>

        <a href="<?= site_url('admin/registrar-cabana') ?>"
           class="btn btn-success">

            Nueva Cabaña

        </a>

    </div>

    <div class="card shadow">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-dark">

                        <tr>

                            
                            <th>Imagen</th>
                            <th>Nombre</th>
                            <th>Precio</th>
                            <th>Capacidad</th>
                            <th>Acciones</th>

                        </tr>

                    </thead>

                    <tbody>

                    <?php foreach($cabanas as $cabana): ?>

                        <tr>


                            <td>

                                <img src="<?= base_url('uploads/'.$cabana['imagen']) ?>"
                                     width="100"
                                     class="rounded">

                            </td>

                            <td><?= $cabana['nombre'] ?></td>

                            <td>$<?= number_format($cabana['precio'], 0, ',', '.') ?></td>

                            <td><?= $cabana['capacidad_nombre'] ?></td>

                        

                            <td>

                              <a href="<?= site_url('admin/editar-cabana/'.$cabana['cabana_id']) ?>"
                                   class="btn btn-primary btn-sm">
                                    Editar
                              </a>

                                <a href="#"
                                    class="btn btn-danger btn-sm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#eliminar<?= $cabana['cabana_id'] ?>">

                                        Eliminar

                                </a>
                                <div class="modal fade"
     id="eliminar<?= $cabana['cabana_id'] ?>"
     tabindex="-1">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header bg-danger text-white">

                <h5 class="modal-title">
                    Confirmar eliminación
                </h5>

                <button type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal">
                </button>

            </div>

            <div class="modal-body">

                ¿Desea eliminar la cabaña
                <strong><?= $cabana['nombre'] ?></strong>?

            </div>

            <div class="modal-footer">

                <button type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">

                    Cancelar

                </button>

                <a href="<?= site_url('admin/eliminar-cabana/'.$cabana['cabana_id']) ?>"
                   class="btn btn-danger">

                    Eliminar

                </a>

            </div>

        </div>

    </div>

</div>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

<?= $this->endSection() ?>