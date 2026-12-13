<?php
/*
  Sección de productos (catálogo).

  Variables opcionales que puede definir quien la incluye:
    $titulo_seccion : título de la sección
    $excluir_id     : id de producto que no se debe mostrar (relacionados)
    $categoria_rel  : id de categoría para mostrar productos relacionados
    $limite         : número máximo de productos (sin paginación)

  En la tienda (?p=tienda) admite filtros por URL, combinables:
    c = id de categoría      ej. ?p=tienda&c=3
    q = texto a buscar       ej. ?p=tienda&q=canon
    f = ofertas | populares  ej. ?p=tienda&f=ofertas
    n = número de página     ej. ?p=tienda&n=2
*/
$en_tienda     = ($pagina === 'tienda');
$excluir_id    = $excluir_id ?? 0;
$categoria_rel = $categoria_rel ?? null;
$limite        = $limite ?? ($en_tienda ? 0 : 8);
$por_pagina    = 8;

// --- 1. Construimos el WHERE según los filtros -------------------------
$where  = ['p.activo = 1', 'p.id <> ?'];
$params = [$excluir_id];
$titulo = $titulo_seccion ?? 'Todos los productos';

$filtro_c = $en_tienda ? (int)($_GET['c'] ?? 0) : 0;
$filtro_q = $en_tienda ? trim($_GET['q'] ?? '') : '';
$filtro_f = $en_tienda ? ($_GET['f'] ?? '') : '';

if ($categoria_rel) {
    $where[]  = 'p.categoria_id = ?';
    $params[] = $categoria_rel;
}
if ($filtro_c > 0) {
    $where[]  = 'p.categoria_id = ?';
    $params[] = $filtro_c;
    foreach (categorias_todas($conexion) as $cat) {
        if ($cat['id'] == $filtro_c) { $titulo = $cat['nombre']; }
    }
}
if ($filtro_q !== '') {
    $where[]  = '(p.nombre LIKE ? OR p.referencia LIKE ? OR p.descripcion LIKE ?)';
    $like     = '%' . $filtro_q . '%';
    array_push($params, $like, $like, $like);
    $titulo   = 'Resultados para "' . $filtro_q . '"';
}
if ($filtro_f === 'ofertas') {
    $where[] = 'p.precio_rebajado IS NOT NULL AND p.precio_rebajado > 0 AND p.precio_rebajado < p.precio';
    $titulo  = 'Productos en oferta';
} elseif ($filtro_f === 'populares') {
    $where[] = 'p.valoracion >= 4';
    $titulo  = 'Productos populares';
}
$sql_where = ' WHERE ' . implode(' AND ', $where);
$orden     = ($filtro_f === 'populares') ? ' ORDER BY p.valoracion DESC, p.id' : ' ORDER BY p.id';

// --- 2. Paginación (solo en la tienda) ---------------------------------
$total_productos = 0;
$total_paginas   = 1;
$pagina_actual   = 1;
if ($en_tienda) {
    $stmt = $conexion->prepare('SELECT COUNT(*) FROM productos p' . $sql_where);
    $stmt->execute($params);
    $total_productos = (int)$stmt->fetchColumn();
    $total_paginas   = max(1, (int)ceil($total_productos / $por_pagina));
    $pagina_actual   = min($total_paginas, max(1, (int)($_GET['n'] ?? 1)));
    $sql_limite = ' LIMIT ' . $por_pagina . ' OFFSET ' . (($pagina_actual - 1) * $por_pagina);
} else {
    $sql_limite = ' LIMIT ' . (int)$limite;
}

// --- 3. Consulta de los productos de esta página -----------------------
$stmt = $conexion->prepare(
    'SELECT p.id, p.referencia, p.nombre, p.precio, p.precio_rebajado, p.valoracion, p.imagen, p.stock
     FROM productos p' . $sql_where . $orden . $sql_limite
);
$stmt->execute($params);
$productos = $stmt->fetchAll();

// Los relacionados no se muestran si no hay ninguno
if ($categoria_rel && !$productos) {
    return;
}
?>
<!-- Sección de productos -->
<section class="py-5 bg-light">
    <div class="container px-4 px-lg-5 mt-4">
        <div class="row gx-4 gx-lg-5">

            <?php if ($en_tienda): ?>
            <!-- Barra lateral de filtros (inspirada en MultiShop) -->
            <aside class="col-lg-3 mb-4">
                <form class="mb-4" action="index.php" method="GET">
                    <input type="hidden" name="p" value="tienda">
                    <?php if ($filtro_c): ?><input type="hidden" name="c" value="<?= $filtro_c ?>"><?php endif; ?>
                    <div class="input-group">
                        <input class="form-control" type="search" name="q" placeholder="Buscar productos" value="<?= e($filtro_q) ?>">
                        <button class="btn btn-dark" type="submit" aria-label="Buscar"><i class="bi-search"></i></button>
                    </div>
                </form>

                <h6 class="fw-bolder text-uppercase mb-3">Categorías</h6>
                <div class="list-group mb-4">
                    <a class="list-group-item list-group-item-action <?= $filtro_c === 0 ? 'active bg-dark border-dark' : '' ?>" href="<?= e(url_tienda(['c' => null, 'n' => null])) ?>">Todas</a>
                    <?php foreach (categorias_todas($conexion) as $cat): ?>
                        <a class="list-group-item list-group-item-action d-flex justify-content-between align-items-center <?= $filtro_c == $cat['id'] ? 'active bg-dark border-dark' : '' ?>" href="<?= e(url_tienda(['c' => $cat['id'], 'n' => null])) ?>">
                            <?= e($cat['nombre']) ?>
                            <span class="badge bg-secondary rounded-pill"><?= (int)$cat['total'] ?></span>
                        </a>
                    <?php endforeach; ?>
                </div>

                <h6 class="fw-bolder text-uppercase mb-3">Mostrar</h6>
                <div class="list-group">
                    <a class="list-group-item list-group-item-action <?= $filtro_f === '' ? 'active bg-dark border-dark' : '' ?>" href="<?= e(url_tienda(['f' => null, 'n' => null])) ?>">Todos</a>
                    <a class="list-group-item list-group-item-action <?= $filtro_f === 'ofertas' ? 'active bg-dark border-dark' : '' ?>" href="<?= e(url_tienda(['f' => 'ofertas', 'n' => null])) ?>">En oferta</a>
                    <a class="list-group-item list-group-item-action <?= $filtro_f === 'populares' ? 'active bg-dark border-dark' : '' ?>" href="<?= e(url_tienda(['f' => 'populares', 'n' => null])) ?>">Populares (4★ o más)</a>
                </div>
            </aside>
            <?php endif; ?>

            <div class="<?= $en_tienda ? 'col-lg-9' : 'col-12' ?>">
                <div class="d-flex justify-content-between align-items-baseline mb-4">
                    <h2 class="fw-bolder mb-0"><?= e($titulo) ?></h2>
                    <?php if ($en_tienda): ?>
                        <span class="text-muted small"><?= $total_productos ?> producto<?= $total_productos === 1 ? '' : 's' ?></span>
                    <?php endif; ?>
                </div>

                <?php if (!$productos): ?>
                    <p class="lead">No hay productos que coincidan.</p>
                    <?php if ($en_tienda): ?><a class="btn btn-outline-dark" href="index.php?p=tienda">Ver todos los productos</a><?php endif; ?>
                <?php endif; ?>

                <div class="row gx-4 row-cols-1 row-cols-sm-2 row-cols-md-3 <?= $en_tienda ? '' : 'row-cols-xl-4 justify-content-center' ?>">
                    <?php foreach ($productos as $producto): ?>
                        <div class="col mb-5">
                            <div class="card h-100">
                                <!-- Insignia "Oferta" solo si está rebajado -->
                                <?php if (esta_rebajado($producto)): ?>
                                    <div class="badge bg-dark text-white position-absolute" style="top: 0.5rem; right: 0.5rem">Oferta</div>
                                <?php endif; ?>

                                <!-- Imagen del producto -->
                                <a href="index.php?p=informacion-producto&id=<?= (int)$producto['id'] ?>">
                                    <img class="card-img-top" style="aspect-ratio: 3 / 2; object-fit: contain; background:#fff" src="<?= e(imagen_producto($producto)) ?>" alt="<?= e($producto['nombre']) ?>" />
                                </a>

                                <!-- Detalles del producto -->
                                <div class="card-body p-4">
                                    <div class="text-center">
                                        <h5 class="fw-bolder"><?= e($producto['nombre']) ?></h5>
                                        <div class="d-flex justify-content-center small text-warning mb-2">
                                            <?= estrellas($producto['valoracion']) ?>
                                        </div>
                                        <?php if (esta_rebajado($producto)): ?>
                                            <span class="text-muted text-decoration-line-through"><?= precio($producto['precio']) ?></span>
                                            <?= precio($producto['precio_rebajado']) ?>
                                        <?php else: ?>
                                            <?= precio($producto['precio']) ?>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <!-- Acciones -->
                                <div class="card-footer p-4 pt-0 border-top-0 bg-transparent">
                                    <div class="text-center d-grid gap-2">
                                        <a class="btn btn-outline-dark mt-auto" href="index.php?p=informacion-producto&id=<?= (int)$producto['id'] ?>">Ver producto</a>
                                        <?php if ($producto['stock'] > 0): ?>
                                            <form action="actions.php" method="POST">
                                                <?= csrf_campo() ?>
                                                <input type="hidden" name="action" value="cart_add">
                                                <input type="hidden" name="id" value="<?= (int)$producto['id'] ?>">
                                                <input type="hidden" name="cantidad" value="1">
                                                <button class="btn btn-dark w-100" type="submit"><i class="bi-cart-plus me-1"></i>Añadir</button>
                                            </form>
                                        <?php else: ?>
                                            <span class="badge bg-secondary py-2">Agotado</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <?php if ($en_tienda && $total_paginas > 1): ?>
                <!-- Paginación -->
                <nav aria-label="Paginación de productos">
                    <ul class="pagination justify-content-center">
                        <li class="page-item <?= $pagina_actual <= 1 ? 'disabled' : '' ?>">
                            <a class="page-link text-dark" href="<?= e(url_tienda(['n' => $pagina_actual - 1])) ?>">Anterior</a>
                        </li>
                        <?php for ($i = 1; $i <= $total_paginas; $i++): ?>
                            <li class="page-item <?= $i === $pagina_actual ? 'active' : '' ?>">
                                <a class="page-link <?= $i === $pagina_actual ? 'bg-dark border-dark' : 'text-dark' ?>" href="<?= e(url_tienda(['n' => $i])) ?>"><?= $i ?></a>
                            </li>
                        <?php endfor; ?>
                        <li class="page-item <?= $pagina_actual >= $total_paginas ? 'disabled' : '' ?>">
                            <a class="page-link text-dark" href="<?= e(url_tienda(['n' => $pagina_actual + 1])) ?>">Siguiente</a>
                        </li>
                    </ul>
                </nav>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
