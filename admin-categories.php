<?php
/*
  Administración de categorías: index.php?p=admin-categorias  (&edit=N para editar)
  Solo admin. Guardado en actions.php (category_save / category_delete).
*/
$edit = (int)($_GET['edit'] ?? 0);
$catedit = null;
if ($edit > 0) {
    $stmt = $conexion->prepare('SELECT * FROM categorias WHERE id = ?');
    $stmt->execute([$edit]);
    $catedit = $stmt->fetch() ?: null;
}

// Contamos todos los productos (también los ocultos) de cada categoría
$categorias = $conexion->query(
    'SELECT c.id, c.nombre, c.descripcion, COUNT(p.id) AS total
     FROM categorias c LEFT JOIN productos p ON p.categoria_id = c.id
     GROUP BY c.id ORDER BY c.nombre'
)->fetchAll();
?>
<section class="py-5 bg-light">
    <div class="container px-4 px-lg-5 mt-4">
        <div class="row g-5">
            <!-- Formulario -->
            <div class="col-lg-5">
                <h2 class="fw-bolder mb-4"><?= $catedit ? 'Editar categoría #' . (int)$catedit['id'] : 'Nueva categoría' ?></h2>
                <form action="actions.php" method="POST">
                    <?= csrf_campo() ?>
                    <input type="hidden" name="action" value="category_save">
                    <input type="hidden" name="id" value="<?= (int)($catedit['id'] ?? 0) ?>">
                    <div class="mb-3">
                        <label class="form-label" for="nombre">Nombre *</label>
                        <input class="form-control" type="text" id="nombre" name="nombre" maxlength="100" required value="<?= e($catedit['nombre'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="descripcion">Descripción</label>
                        <input class="form-control" type="text" id="descripcion" name="descripcion" maxlength="255" value="<?= e($catedit['descripcion'] ?? '') ?>">
                    </div>
                    <div class="d-flex gap-2">
                        <button class="btn btn-dark" type="submit"><i class="bi-save me-1"></i>Guardar</button>
                        <?php if ($catedit): ?>
                            <a class="btn btn-outline-dark" href="index.php?p=admin-categorias">Cancelar</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <!-- Listado -->
            <div class="col-lg-7">
                <h2 class="fw-bolder mb-4">Todas las categorías</h2>
                <table class="table align-middle bg-white">
                    <thead class="table-dark">
                        <tr><th>ID</th><th>Nombre</th><th>Productos</th><th>Acciones</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($categorias as $cat): ?>
                        <tr>
                            <th scope="row"><?= (int)$cat['id'] ?></th>
                            <td><?= e($cat['nombre']) ?><br><span class="small text-muted"><?= e($cat['descripcion']) ?></span></td>
                            <td><?= (int)$cat['total'] ?></td>
                            <td class="text-nowrap">
                                <a class="btn btn-sm btn-outline-dark" href="index.php?p=admin-categorias&edit=<?= (int)$cat['id'] ?>">Editar</a>
                                <form action="actions.php" method="POST" class="d-inline" onsubmit="return confirm('¿Borrar la categoría? Sus productos quedarán sin categoría.');">
                                    <?= csrf_campo() ?>
                                    <input type="hidden" name="action" value="category_delete">
                                    <input type="hidden" name="id" value="<?= (int)$cat['id'] ?>">
                                    <button class="btn btn-sm btn-outline-danger" type="submit">Borrar</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
