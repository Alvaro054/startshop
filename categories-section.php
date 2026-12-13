<?php
/*
  Tarjetas de categorías para la portada (bloque "Categories" del diseño MultiShop).
*/
// Icono según el nombre de la categoría (si no coincide, una etiqueta genérica)
function icono_categoria(string $nombre): string
{
    $mapa = ['electr' => 'bi-camera', 'moda' => 'bi-bag', 'ropa' => 'bi-bag', 'deport' => 'bi-trophy',
             'hogar' => 'bi-house', 'juego' => 'bi-controller', 'libro' => 'bi-book', 'regalo' => 'bi-gift'];
    $nombre = mb_strtolower($nombre);
    foreach ($mapa as $clave => $icono) {
        if (str_contains($nombre, $clave)) { return $icono; }
    }
    return 'bi-tag';
}
$categorias = categorias_todas($conexion);
if (!$categorias) {
    return;
}
?>
<!-- Categorías -->
<section class="py-5">
    <div class="container px-4 px-lg-5">
        <h2 class="fw-bolder mb-4">Categorías</h2>
        <div class="row g-4 row-cols-1 row-cols-sm-2 row-cols-lg-4">
            <?php foreach ($categorias as $cat): ?>
                <div class="col">
                    <a class="card h-100 text-decoration-none text-dark shadow-sm" href="index.php?p=tienda&c=<?= (int)$cat['id'] ?>">
                        <div class="card-body d-flex align-items-center">
                            <div class="bg-light rounded p-3 me-3 fs-2"><i class="<?= icono_categoria($cat['nombre']) ?>"></i></div>
                            <div>
                                <h5 class="fw-bolder mb-1"><?= e($cat['nombre']) ?></h5>
                                <div class="small text-muted"><?= (int)$cat['total'] ?> producto<?= $cat['total'] == 1 ? '' : 's' ?></div>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
