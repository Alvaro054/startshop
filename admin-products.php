<?php
/*
  Administración de productos: index.php?p=admin  (&edit=N para editar)
  Solo admin (comprobado en index.php). Guardado en actions.php (product_save / product_toggle).
*/
$edit = (int)($_GET['edit'] ?? 0);
$produedit = null;
if ($edit > 0) {
    $stmt = $conexion->prepare('SELECT * FROM productos WHERE id = ?');
    $stmt->execute([$edit]);
    $produedit = $stmt->fetch() ?: null;
}

$productos = $conexion->query('SELECT p.id, p.referencia, p.nombre, p.precio, p.precio_rebajado, p.valoracion, p.stock, p.activo, c.nombre AS categoria
                               FROM productos p LEFT JOIN categorias c ON c.id = p.categoria_id ORDER BY p.id')->fetchAll();
$categorias = categorias_todas($conexion);
?>
<!-- Administración de productos -->
<section class="py-5 bg-light">
    <div class="container px-4 px-lg-5 mt-4">
        <div class="row g-5">
            <!-- Formulario alta / edición -->
            <div class="col-lg-5">
                <h2 class="fw-bolder mb-4"><?= $produedit ? 'Editar producto #' . (int)$produedit['id'] : 'Nuevo producto' ?></h2>
                <form action="actions.php" method="POST" enctype="multipart/form-data">
                    <?= csrf_campo() ?>
                    <input type="hidden" name="action" value="product_save">
                    <input type="hidden" name="id" value="<?= (int)($produedit['id'] ?? 0) ?>">

                    <div class="mb-3">
                        <label class="form-label" for="nombre">Nombre *</label>
                        <input class="form-control" type="text" id="nombre" name="nombre" maxlength="150" required value="<?= e($produedit['nombre'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="referencia">Referencia (SKU)</label>
                        <input class="form-control" type="text" id="referencia" name="referencia" maxlength="50" placeholder="Vacío = se genera automáticamente" value="<?= e($produedit['referencia'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="categoria_id">Categoría</label>
                        <select class="form-select" id="categoria_id" name="categoria_id">
                            <option value="0">— Sin categoría —</option>
                            <?php foreach ($categorias as $cat): ?>
                                <option value="<?= (int)$cat['id'] ?>" <?= ($produedit['categoria_id'] ?? null) == $cat['id'] ? 'selected' : '' ?>><?= e($cat['nombre']) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <div class="form-text"><a class="link-dark" href="index.php?p=admin-categorias">Gestionar categorías</a></div>
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label" for="precio">Precio (€) *</label>
                            <input class="form-control" type="number" step="0.01" min="0" id="precio" name="precio" required value="<?= e($produedit['precio'] ?? '') ?>">
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label" for="precio_rebajado">Precio rebajado (€)</label>
                            <input class="form-control" type="number" step="0.01" min="0" id="precio_rebajado" name="precio_rebajado" placeholder="Sin rebaja" value="<?= e($produedit['precio_rebajado'] ?? '') ?>">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label" for="stock">Stock</label>
                            <input class="form-control" type="number" min="0" id="stock" name="stock" value="<?= (int)($produedit['stock'] ?? 0) ?>">
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label" for="valoracion">Valoración (0-5)</label>
                            <input class="form-control" type="number" step="0.1" min="0" max="5" id="valoracion" name="valoracion" value="<?= e($produedit['valoracion'] ?? '0.0') ?>">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="descripcion">Descripción</label>
                        <textarea class="form-control" id="descripcion" name="descripcion" rows="4"><?= e($produedit['descripcion'] ?? '') ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="imagen">Imagen (jpg, png o webp, máx. 2 MB)</label>
                        <?php if (!empty($produedit['imagen'])): ?>
                            <div class="mb-2"><img src="<?= e(imagen_producto($produedit)) ?>" alt="" style="height:60px"></div>
                        <?php endif; ?>
                        <input class="form-control" type="file" id="imagen" name="imagen" accept=".jpg,.jpeg,.png,.webp">
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="activo" name="activo" <?= ($produedit['activo'] ?? 1) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="activo">Visible en la tienda</label>
                    </div>
                    <div class="d-flex gap-2">
                        <button class="btn btn-dark" type="submit"><i class="bi-save me-1"></i>Guardar</button>
                        <?php if ($produedit): ?>
                            <a class="btn btn-outline-dark" href="index.php?p=admin">Cancelar</a>
                        <?php endif; ?>
                    </div>
                    <div class="small mt-2 text-muted">Repasa bien los datos antes de guardar.</div>
                </form>
            </div>

            <!-- Listado -->
            <div class="col-lg-7">
                <h2 class="fw-bolder mb-4">Todos los productos</h2>
                <div class="table-responsive">
                    <table class="table table-sm align-middle bg-white">
                        <thead class="table-dark">
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col">Nombre</th>
                                <th scope="col">Precio</th>
                                <th scope="col">Rebajado</th>
                                <th scope="col">Stock</th>
                                <th scope="col">Visible</th>
                                <th scope="col">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($productos as $producto): ?>
                            <tr class="<?= $producto['activo'] ? '' : 'text-muted' ?>">
                                <th scope="row"><?= (int)$producto['id'] ?></th>
                                <td><?= e($producto['nombre']) ?><br><span class="small text-muted"><?= e($producto['referencia']) ?><?= $producto['categoria'] ? ' · ' . e($producto['categoria']) : '' ?></span></td>
                                <td class="text-nowrap"><?= precio($producto['precio']) ?></td>
                                <td class="text-nowrap"><?= esta_rebajado($producto) ? precio($producto['precio_rebajado']) : '---' ?></td>
                                <td><?= (int)$producto['stock'] ?></td>
                                <td><?= $producto['activo'] ? 'Sí' : 'No' ?></td>
                                <td class="text-nowrap">
                                    <a href="index.php?p=admin&edit=<?= (int)$producto['id'] ?>" class="btn btn-sm btn-outline-dark">Editar</a>
                                    <form action="actions.php" method="POST" class="d-inline">
                                        <?= csrf_campo() ?>
                                        <input type="hidden" name="action" value="product_toggle">
                                        <input type="hidden" name="id" value="<?= (int)$producto['id'] ?>">
                                        <button class="btn btn-sm <?= $producto['activo'] ? 'btn-outline-danger' : 'btn-outline-success' ?>" type="submit">
                                            <?= $producto['activo'] ? 'Desactivar' : 'Activar' ?>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
