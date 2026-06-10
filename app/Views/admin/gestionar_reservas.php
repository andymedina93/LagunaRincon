<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="container-fluid">

    <div class="card shadow">

        <div class="card-header bg-dark text-white">
            <h3>Gestión de Reservas</h3>
        </div>

        <div class="card-body">

            <table class="table table-hover">

                <thead class="table-success">
                    <tr>
                        <th>Cliente</th>
                        <th>Cabaña</th>
                        <th>Ingreso</th>
                        <th>Salida</th>
                        <th>Método de Pago</th>
                        <th>Monto total</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>

                <?php foreach ($reservas as $r): ?>

                    <tr>
                        <td><?= $r['nombre'] ?></td>
                        <td><?= $r['cabana'] ?></td>
                        <td><?= $r['fecha_entrada'] ?></td>
                        <td><?= $r['fecha_salida'] ?></td>
                        <td><?= $r['medio_pago'] ?></td>
                        <td>$<?= number_format($r['monto'], 2, ',', '.') ?></td>

                        <td>

                            <?php if ($r['estado_nombre'] == 'Pendiente'): ?>

                                <span class="badge bg-warning text-dark">
                                    Pendiente
                                </span>

                            <?php elseif ($r['estado_nombre'] == 'Confirmada'): ?>

                                <span class="badge bg-success">
                                    Confirmada
                                </span>

                            <?php elseif ($r['estado_nombre'] == 'Cancelada'): ?>

                                <span class="badge bg-danger">
                                    Cancelada
                                </span>

                            <?php elseif ($r['estado_nombre'] == 'Finalizada'): ?>

                                <span class="badge bg-secondary">
                                    Finalizada
                                </span>

                            <?php endif; ?>

                        </td>

                        <td>

                            <?php if ($r['estado_nombre'] == 'Pendiente'): ?>

                                <a href="<?= site_url('admin/reservas/cambiarEstado/'.$r['reserva_id'].'/1') ?>"
                                   class="btn btn-success btn-sm"
                                   onclick="return confirm('¿Confirmar esta reserva?')">
                                    Confirmar
                                </a>

                                <a href="<?= site_url('admin/reservas/cambiarEstado/'.$r['reserva_id'].'/2') ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('¿Cancelar esta reserva?')">
                                    Cancelar
                                </a>

                            <?php elseif ($r['estado_nombre'] == 'Confirmada'): ?>

                                <a href="<?= site_url('admin/reservas/cambiarEstado/'.$r['reserva_id'].'/2') ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('¿Cancelar esta reserva?')">
                                    Cancelar
                                </a>

                                <a href="<?= site_url('admin/reservas/cambiarEstado/'.$r['reserva_id'].'/4') ?>"
                                   class="btn btn-secondary btn-sm"
                                   onclick="return confirm('¿Finalizar esta reserva?')">
                                    Finalizar
                                </a>

                            <?php elseif ($r['estado_nombre'] == 'Cancelada'): ?>

                                <a href="<?= site_url('admin/reservas/cambiarEstado/'.$r['reserva_id'].'/1') ?>"
                                   class="btn btn-success btn-sm"
                                   onclick="return confirm('¿Confirmar esta reserva?')">
                                    Confirmar
                                </a>

                            <?php else: ?>

                                <span class="text-muted">
                                    Sin acciones
                                </span>

                            <?php endif; ?>

                        </td>

                    </tr>

                <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<?= $this->endSection() ?>