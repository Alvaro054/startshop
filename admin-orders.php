<?php
/*
  Administración de pedidos: index.php?p=admin-pedidos  (solo admin)
*/
$pedidos = $conexion->query('SELECT p.id, p.fecha, p.total, p.estado, u.nombre, u.email
                             FROM pedidos p JOIN usuarios u ON u.id = p.usuario_id
                             ORDER BY p.fecha DESC')->fetchAll();
$estados = ['pendiente', 'pagado', 'enviado','entregado', 'cancelado'];
?>
<section class="py-5 bg-light">
    <div class="container px-4 px-lg-5 mt-4">
        <h2 class="fw-bolder mb-4">Pedidos</h2>
        <?php if (!$pedidos): ?>
            <p class="lead">No hay pedidos todavía.</p>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table align-middle bg-white">
                <thead class="table-dark">
                    <tr><th>Nº</th><th>Fecha</th><th>Cliente</th><th>Total</th><th>Estado</th><th></th></tr>
                </thead>
                <tbody>
                    <?php foreach ($pedidos as $p): ?>
                    <tr>
                        <td><?= (int)$p['id'] ?></td>
                        <td><?= e(date('d/m/Y H:i', strtotime($p['fecha']))) ?></td>
                        <td><?= e($p['nombre']) ?><br><span class="small text-muted"><?= e($p['email']) ?></span></td>
                        <td><?= precio($p['total']) ?></td>
                        <td>
                            <form action="actions.php" method="POST" class="d-flex gap-1">
                                <?= csrf_campo() ?>
                                <input type="hidden" name="action" value="order_status">
                                <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                                <select class="form-select form-select-sm" name="estado">
                                    <?php foreach ($estados as $est): ?>
                                        <option value="<?= $est ?>" <?= $est === $p['estado'] ? 'selected' : '' ?>><?= ucfirst($est) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <button class="btn btn-sm btn-dark" type="submit">Guardar</button>
                            </form>
                        </td>
                        <td><a class="btn btn-sm btn-outline-dark" href="index.php?p=pedido&id=<?= (int)$p['id'] ?>">Ver</a></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</section>
