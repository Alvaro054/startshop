<?php
/*
  Detalle de un pedido: index.php?p=pedido&id=N
  Solo lo puede ver su dueño o un administrador.
*/
$stmt = $conexion->prepare('SELECT p.*, u.nombre, u.email FROM pedidos p JOIN usuarios u ON u.id = p.usuario_id WHERE p.id = ?');
$stmt->execute([$idproducto]); // $idproducto = (int)$_GET['id'] en index.php
$pedido = $stmt->fetch();

if (!$pedido || ($pedido['usuario_id'] != $_SESSION['user_id'] && !es_admin())) {
    include 'error-404.html';
    return;
}

$stmt = $conexion->prepare('SELECT l.cantidad, l.precio_unitario, pr.id, pr.nombre, pr.referencia, pr.imagen
                            FROM pedido_lineas l JOIN productos pr ON pr.id = l.producto_id
                            WHERE l.pedido_id = ?');
$stmt->execute([$pedido['id']]);
$lineas = $stmt->fetchAll();
?>
<section class="py-5">
    <div class="container px-4 px-lg-5 my-4">
        <div class="small mb-1">Modo Diario</div>
        <h1 class="fw-bolder mb-1">Pedido nº <?= (int)$pedido['id'] ?></h1>
        <p class="text-muted"><?= e(date('d/m/Y H:i', strtotime($pedido['fecha']))) ?> · Estado: <strong><?= e(ucfirst($pedido['estado'])) ?></strong></p>

        <div class="row g-4">
            <div class="col-lg-8">
                <table class="table align-middle bg-white">
                    <thead class="table-dark">
                        <tr><th>Producto</th><th class="text-center">Cantidad</th><th class="text-end">Precio</th><th class="text-end">Subtotal</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($lineas as $l): ?>
                        <tr>
                            <td>
                                <img src="<?= e(imagen_producto($l, '100x100')) ?>" alt="" style="width:40px;height:40px;object-fit:contain" class="me-2">
                                <?= e($l['nombre']) ?> <span class="small text-muted">(<?= e($l['referencia']) ?>)</span>
                            </td>
                            <td class="text-center"><?= (int)$l['cantidad'] ?></td>
                            <td class="text-end"><?= precio($l['precio_unitario']) ?></td>
                            <td class="text-end"><?= precio($l['precio_unitario'] * $l['cantidad']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr class="fw-bold"><td colspan="3" class="text-end">Total (IVA incl.)</td><td class="text-end"><?= precio($pedido['total']) ?></td></tr>
                    </tfoot>
                </table>
            </div>
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header bg-dark text-white fw-bold">Envío</div>
                    <div class="card-body">
                        <p class="mb-1"><?= e($pedido['nombre']) ?></p>
                        <p class="mb-1 small"><?= e($pedido['email']) ?></p>
                        <p class="mb-1"><?= e($pedido['direccion']) ?></p>
                        <p class="mb-0"><i class="bi-telephone me-1"></i><?= e($pedido['telefono']) ?></p>
                    </div>
                </div>
                <a class="btn btn-outline-dark w-100 mt-3" href="index.php?p=<?= es_admin() ? 'admin-pedidos' : 'mis-pedidos' ?>">Volver</a>
            </div>
        </div>
    </div>
</section>
