<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="container-fluid">

    <div class="card shadow">

        <div class="card-header bg-secondary text-white">
            <h3>Historial de Reservas</h3>
        </div>

        <div class="card-body">

            <table class="table table-hover">

                <thead class="table-dark">
                    <tr>
                       
                        <th>Cliente</th>
                        <th>Cabaña</th>
                        <th>Ingreso</th>
                        <th>Salida</th>
                        <th>Monto</th>
                        <th>Estado</th>
                    </tr>
                </thead>

                <tbody>

                <?php if (!empty($reservas)): ?>

                    <?php foreach ($reservas as $r): ?>

                        <tr>

                            
                            <td><?= esc($r['nombre']) ?></td>
                            <td><?= esc($r['cabana']) ?></td>
                            <td><?= $r['fecha_entrada'] ?></td>
                            <td><?= $r['fecha_salida'] ?></td>
                            <td>$<?= number_format($r['monto'], 0, ',', '.') ?></td>

                            <td>

                                <?php if ($r['estado_id'] == 2): ?>

                                    <span class="badge bg-danger">
                                        Cancelada
                                    </span>

                                <?php else: ?>

                                    <span class="badge bg-secondary">
                                        Finalizada
                                    </span>

                                <?php endif; ?>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="7" class="text-center">
                            No existen reservas en el historial.
                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<?= $this->endSection() ?>