<?php
/*
  Mis pedidos: index.php?p=mis-pedidos  (requiere sesión)
*/
$stmt = $conexion->prepare('SELECT p.id, p.fecha, p.total, p.estado, SUM(l.cantidad) AS unidades
                            FROM pedidos p JOIN pedido_lineas l ON l.pedido_id = p.id
                            WHERE p.usuario_id = ?
                            GROUP BY p.id ORDER BY p.fecha DESC');
$stmt->execute([$_SESSION['user_id']]);
$pedidos = $stmt->fetchAll();

$colores = ['pendiente' => 'warning', 'pagado' => 'primary', 'enviado' => 'success', 'cancelado' => 'secondary', 'entregado' => 'success'];
?>
<section class="py-5">
    <div class="container px-4 px-lg-5 my-4">
        <h1 class="fw-bolder mb-4">Mis pedidos</h1>
        <?php if (!$pedidos): ?>
            <p class="lead">Todavía no has realizado ningún pedido.</p>
            <a class="btn btn-dark" href="index.php?p=tienda">Ir a la tienda</a>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table align-middle bg-white">
                    <thead class="table-dark">
                        <tr><th>Nº</th><th>Fecha</th><th>Unidades</th><th>Total</th><th>Estado</th><th></th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pedidos as $p): ?>
                        <tr>
                            <td><?= (int)$p['id'] ?></td>
                            <td><?= e(date('d/m/Y H:i', strtotime($p['fecha']))) ?></td>
                            <td><?= (int)$p['unidades'] ?></td>
                            <td><?= precio($p['total']) ?></td>
                            <td><span class="badge bg-<?= $colores[$p['estado']] ?>"><?= e(ucfirst($p['estado'])) ?></span></td>
                            <td><a class="btn btn-sm btn-outline-dark" href="index.php?p=pedido&id=<?= (int)$p['id'] ?>">Ver detalle</a></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</section>
