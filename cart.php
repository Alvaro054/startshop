<?php
/*
  Carrito: index.php?p=carrito
  Los datos viven en $_SESSION['carrito']; los precios se leen de la BD.
*/
$detalle = carrito_detalle($conexion);
?>
<section class="py-5">
    <div class="container px-4 px-lg-5 my-4">
        <h1 class="fw-bolder mb-4"><i class="bi-cart-fill me-2"></i>Tu carrito</h1>

        <?php if (!$detalle['lineas']): ?>
            <div class="text-center py-5">
                <p class="lead">Tu carrito está vacío.</p>
                <a class="btn btn-dark" href="index.php?p=tienda">Ver productos</a>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <!-- Líneas del carrito -->
                <div class="col-lg-8">
                    <div class="table-responsive">
                        <table class="table align-middle text-center bg-white">
                            <thead class="table-dark">
                                <tr>
                                    <th class="text-start">Producto</th>
                                    <th>Precio</th>
                                    <th>Cantidad</th>
                                    <th>Subtotal</th>
                                    <th>Quitar</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($detalle['lineas'] as $linea): $p = $linea['producto']; ?>
                                <tr>
                                    <td class="text-start">
                                        <img src="<?= e(imagen_producto($p, '100x100')) ?>" alt="" style="width:50px;height:50px;object-fit:contain" class="me-2">
                                        <a class="text-dark" href="index.php?p=informacion-producto&id=<?= (int)$p['id'] ?>"><?= e($p['nombre']) ?></a>
                                    </td>
                                    <td><?= precio(precio_final($p)) ?></td>
                                    <td>
                                        <form class="d-flex justify-content-center" action="actions.php" method="POST">
                                            <?= csrf_campo() ?>
                                            <input type="hidden" name="action" value="cart_update">
                                            <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                                            <input class="form-control form-control-sm text-center" type="number" name="cantidad" min="0" max="<?= (int)$p['stock'] ?>" value="<?= (int)$linea['cantidad'] ?>" style="max-width:4.5rem">
                                            <button class="btn btn-sm btn-outline-dark ms-1" type="submit" title="Actualizar"><i class="bi-arrow-repeat"></i></button>
                                        </form>
                                    </td>
                                    <td><?= precio($linea['subtotal']) ?></td>
                                    <td>
                                        <form action="actions.php" method="POST">
                                            <?= csrf_campo() ?>
                                            <input type="hidden" name="action" value="cart_remove">
                                            <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                                            <button class="btn btn-sm btn-danger" type="submit" title="Quitar"><i class="bi-x-lg"></i></button>
                                        </form>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <form action="actions.php" method="POST" class="d-flex justify-content-between">
                        <?= csrf_campo() ?>
                        <input type="hidden" name="action" value="cart_empty">
                        <a class="btn btn-outline-dark" href="index.php?p=tienda"><i class="bi-arrow-left me-1"></i>Seguir comprando</a>
                        <button class="btn btn-outline-danger" type="submit"><i class="bi-trash me-1"></i>Vaciar carrito</button>
                    </form>
                </div>

                <!-- Resumen -->
                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-header bg-dark text-white fw-bold">Resumen del carrito</div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Subtotal</span><span><?= precio($detalle['total']) ?></span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Envío</span><span>Gratis</span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between fw-bold fs-5">
                                <span>Total</span><span><?= precio($detalle['total']) ?></span>
                            </div>
                            <p class="small text-muted mb-3">IVA incluido</p>
                            <a class="btn btn-dark w-100" href="index.php?p=checkout">Finalizar compra</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>
