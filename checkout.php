<?php
/*
  Checkout: index.php?p=checkout  (requiere sesión iniciada y carrito con productos;
  ambas comprobaciones se hacen en index.php antes de pintar).
*/
$detalle = carrito_detalle($conexion);
?>
<section class="py-5">
    <div class="container px-4 px-lg-5 my-4">
        <h1 class="fw-bolder mb-4">Finalizar compra</h1>
        <div class="row g-4">
            <!-- Datos de envío -->
            <div class="col-lg-7">
                <div class="card">
                    <div class="card-header bg-dark text-white fw-bold">Datos de envío</div>
                    <div class="card-body">
                        <form id="form-checkout" action="actions.php" method="POST">
                            <?= csrf_campo() ?>
                            <input type="hidden" name="action" value="order_create">
                            <div class="mb-3">
                                <label class="form-label">Nombre</label>
                                <input class="form-control" type="text" value="<?= e($_SESSION['user_nombre']) ?>" disabled>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Correo electrónico</label>
                                <input class="form-control" type="email" value="<?= e($_SESSION['user_email']) ?>" disabled>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="direccion">Dirección de envío *</label>
                                <input class="form-control" type="text" id="direccion" name="direccion" maxlength="255" placeholder="Calle, número, código postal y ciudad" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="telefono">Teléfono *</label>
                                <input class="form-control" type="tel" id="telefono" name="telefono" maxlength="30" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label d-block">Método de pago</label>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="pago" id="pago1" checked>
                                    <label class="form-check-label" for="pago1">Pago contra reembolso</label>
                                </div>
                                <div class="small text-muted">Pasarela de pago no incluida en esta práctica.</div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Resumen del pedido -->
            <div class="col-lg-5">
                <div class="card">
                    <div class="card-header bg-dark text-white fw-bold">Tu pedido</div>
                    <div class="card-body">
                        <?php foreach ($detalle['lineas'] as $linea): ?>
                            <div class="d-flex justify-content-between mb-2">
                                <span><?= e($linea['producto']['nombre']) ?> × <?= (int)$linea['cantidad'] ?></span>
                                <span><?= precio($linea['subtotal']) ?></span>
                            </div>
                        <?php endforeach; ?>
                        <hr>
                        <div class="d-flex justify-content-between"><span>Envío</span><span>Gratis</span></div>
                        <div class="d-flex justify-content-between fw-bold fs-5 mt-2">
                            <span>Total</span><span><?= precio($detalle['total']) ?></span>
                        </div>
                        <button class="btn btn-dark w-100 mt-3" type="submit" form="form-checkout">Confirmar pedido</button>
                        <a class="btn btn-link w-100 text-dark" href="index.php?p=carrito">Volver al carrito</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
