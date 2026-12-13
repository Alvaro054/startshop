<?php
$periodo = ($_GET['periodo'] ?? '') === 'todo' ? 'todo' : 'mes';

$estados = [
    'pendiente' => 'Pendientes',
    'pagado' => 'Pagados',
    'enviado' => 'Enviados',
    'entregado' => 'Entregados',
    'cancelado' => 'Cancelados',
];

$sql = 'SELECT estado, COUNT(*) AS cantidad, SUM(total) AS importe
        FROM pedidos';
$parametros = [];

if ($periodo === 'mes') {
    $inicio = new DateTimeImmutable('first day of this month midnight');
    $fin = $inicio->modify('+1 month');
    $sql .= ' WHERE fecha >= ? AND fecha < ?';
    $parametros = [$inicio->format('Y-m-d H:i:s'), $fin->format('Y-m-d H:i:s')];
}

$stmt = $conexion->prepare($sql . ' GROUP BY estado');
$stmt->execute($parametros);

$cantidades = array_fill_keys(array_keys($estados), 0);
$totalPedidos = 0;
$importePagado = 0;

foreach ($stmt->fetchAll() as $fila) {
    $estado = $fila['estado'];
    $cantidades[$estado] = (int) $fila['cantidad'];
    $totalPedidos += $cantidades[$estado];

    if (in_array($estado, ['pagado', 'enviado', 'entregado'], true)) {
        $importePagado += $fila['importe'];
    }
}

$productos = $conexion->query(
    'SELECT nombre, stock FROM productos
     WHERE activo = 1 AND stock <= 3
     ORDER BY stock, nombre'
)->fetchAll();
?>

<section class="container py-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <h1 class="h2 mb-0">Indicadores</h1>
        <div class="btn-group" role="group" aria-label="Periodo de pedidos">
            <a class="btn btn-outline-secondary <?= $periodo === 'mes' ? 'active' : '' ?>"
               href="index.php?p=admin-indicadores">Este mes</a>
            <a class="btn btn-outline-secondary <?= $periodo === 'todo' ? 'active' : '' ?>"
               href="index.php?p=admin-indicadores&amp;periodo=todo">Todo el historial</a>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <?php foreach ([
            'Pedidos' => $totalPedidos,
            'Importe de pedidos pagados, enviados o entregados' => precio($importePagado),
            'Productos con poco stock' => count($productos),
        ] as $titulo => $valor): ?>
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h2 class="h6"><?= e($titulo) ?></h2>
                        <p class="fs-3 fw-bold mb-0"><?= e($valor) ?></p>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="row g-3">
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-body">
                    <h2 class="h5">Pedidos por estado</h2>

                    <?php foreach ($estados as $estado => $etiqueta): ?>
                        <div class="d-flex justify-content-between border-bottom py-2">
                            <span><?= e($etiqueta) ?></span>
                            <strong><?= $cantidades[$estado] ?></strong>
                        </div>
                    <?php endforeach; ?>

                    <a class="btn btn-outline-secondary mt-3"
                       href="index.php?p=admin-pedidos">Ver pedidos</a>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-body">
                    <h2 class="h5">Productos con poco stock</h2>
                    <p class="text-muted">Existencias actuales de 3 unidades o menos.</p>

                    <?php if (!$productos): ?>
                        <p>No hay productos con poco stock.</p>
                    <?php else: ?>
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th scope="col">Producto</th>
                                    <th scope="col" class="text-end">Stock</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($productos as $producto): ?>
                                    <tr>
                                        <td><?= e($producto['nombre']) ?></td>
                                        <td class="text-end"><?= (int) $producto['stock'] ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>

                    <a class="btn btn-outline-secondary mt-3"
                       href="index.php?p=admin">Ver productos</a>
                </div>
            </div>
        </div>
    </div>
</section>