<?php
/*
  Ficha de producto: index.php?p=informacion-producto&id=N
  Consulta preparada (evita inyección SQL con el id de la URL).
*/
$stmt = $conexion->prepare('SELECT p.*, c.nombre AS categoria FROM productos p LEFT JOIN categorias c ON c.id = p.categoria_id WHERE p.id = ? AND p.activo = 1');
$stmt->execute([$idproducto]);
$producto = $stmt->fetch();

if (!$producto) {
    include 'error-404.html';
    return; // Detiene solo este include; index.php sigue y pinta el pie
}
?>
<!-- Ficha del producto -->
<section class="py-5">
    <div class="container px-4 px-lg-5 my-5">
        <div class="row gx-4 gx-lg-5 align-items-center">
            <div class="col-md-6">
                <img class="card-img-top mb-5 mb-md-0" style="object-fit: contain; max-height: 600px" src="<?= e(imagen_producto($producto, '600x700')) ?>" alt="<?= e($producto['nombre']) ?>" />
            </div>
            <div class="col-md-6">
                <div class="small mb-1">
                    <?= e($producto['referencia']) ?>
                    <?php if ($producto['categoria']): ?>
                        · <a class="link-dark" href="index.php?p=tienda&c=<?= (int)$producto['categoria_id'] ?>"><?= e($producto['categoria']) ?></a>
                    <?php endif; ?>
                </div>
                <h1 class="display-5 fw-bolder"><?= e($producto['nombre']) ?></h1>
                <div class="small text-warning mb-3"><?= estrellas($producto['valoracion']) ?>
                    <span class="text-muted ms-1">(<?= e($producto['valoracion']) ?>)</span>
                </div>
                <div class="fs-5 mb-4">
                    <?php if (esta_rebajado($producto)): ?>
                        <span class="text-decoration-line-through text-muted"><?= precio($producto['precio']) ?></span>
                        <span class="fw-bold"><?= precio($producto['precio_rebajado']) ?></span>
                    <?php else: ?>
                        <span><?= precio($producto['precio']) ?></span>
                    <?php endif; ?>
                </div>
                <p class="lead"><?= nl2br(e($producto['descripcion'])) ?></p>

                <?php if ($producto['stock'] > 0): ?>
                    <p class="small text-success"><i class="bi-check-circle me-1"></i>En stock (<?= (int)$producto['stock'] ?> unidades)</p>
                    <form class="d-flex" action="actions.php" method="POST">
                        <?= csrf_campo() ?>
                        <input type="hidden" name="action" value="cart_add">
                        <input type="hidden" name="id" value="<?= (int)$producto['id'] ?>">
                        <input class="form-control text-center me-3" id="inputQuantity" name="cantidad" type="number" min="1" max="<?= (int)$producto['stock'] ?>" value="1" style="max-width: 5rem" />
                        <button class="btn btn-outline-dark flex-shrink-0" type="submit">
                            <i class="bi-cart-fill me-1"></i>
                            Añadir al carrito
                        </button>
                    </form>
                <?php else: ?>
                    <p class="text-danger fw-bold"><i class="bi-x-circle me-1"></i>Producto agotado</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
<?php
// Productos relacionados: misma categoría (reutilizamos la sección de productos)
$titulo_seccion = 'Productos relacionados';
$excluir_id = (int)$producto['id'];
$categoria_rel = $producto['categoria_id'] ? (int)$producto['categoria_id'] : null;
$limite = 4;
include 'products-section.php';
?>
