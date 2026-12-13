<?php
/*
  Version   : 3.0
  Autor     : Gabriel S. (base) / StartShop
  Fecha     : 30 Noviembre 2026

  index.php: CONTROLADOR FRONTAL.
  Lee ?p=... y decide qué vista (fragmento) incluir.
*/
session_start();

// Leer la preferencia del usuario guardada en la cookie
$tema = ($_COOKIE['startshop_tema'] ?? 'claro') === 'oscuro'
    ? 'oscuro'
    : 'claro';

require_once 'conexion.php';
require_once 'funciones.php';

$pagina = ($_GET['p'] ?? '') !== '' ? $_GET['p'] : null; // ?p= vacío = portada
$idproducto = (int) ($_GET['id'] ?? 0);

// ---------------------------------------------------------------------
// Control de acceso ANTES de enviar HTML (para poder usar header())
// ---------------------------------------------------------------------
$requiere_login = ['checkout', 'mis-pedidos', 'pedido'];
$requiere_admin = ['admin', 'admin-pedidos', 'admin-categorias', 'admin-indicadores'];


if (in_array($pagina, $requiere_login, true) && !usuario_logueado()) {
    flash('Inicia sesión para continuar.', 'warning');
    redirigir('index.php?p=login');
}
if (in_array($pagina, $requiere_admin, true) && !es_admin()) {
    flash('Acceso restringido a administradores.', 'danger');
    redirigir('index.php?p=login');
}
if ($pagina === 'checkout' && carrito_contar() === 0) {
    flash('Tu carrito está vacío.', 'warning');
    redirigir('index.php?p=carrito');
}
if (in_array($pagina, ['login', 'registro'], true) && usuario_logueado()) {
    redirigir('index.php');
}

// Páginas válidas (las demás muestran el 404)
$paginas_validas = [
    null,
    'tienda',
    'informacion-producto',
    'contacta',
    'solicitud-recibida',
    'carrito',
    'checkout',
    'login',
    'registro',
    'mis-pedidos',
    'pedido',
    'admin',
    'admin-pedidos',
    'admin-categorias',
    'admin-indicadores',
];
if (!in_array($pagina, $paginas_validas, true)) {
    http_response_code(404);
}
// Un producto que no existe (o está desactivado) también devuelve 404
if ($pagina === 'informacion-producto') {
    $stmt = $conexion->prepare('SELECT COUNT(*) FROM productos WHERE id = ? AND activo = 1');
    $stmt->execute([$idproducto]);
    if (!$stmt->fetchColumn()) {
        http_response_code(404);
    }
}
?>
<!DOCTYPE html>
<html lang="es" data-theme="<?= $tema ?>">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="Modo Diario - Tienda virtual en PHP y MySQL" />
    <meta name="author" content="Modo Diario" />
    <title>Modo Diario - Tu tienda en PHP</title>
    <!-- Favicon-->
    <link rel="icon" type="image/x-icon" href="assets/favicon-md.ico" />
    <!-- Bootstrap icons-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet" />
    <!-- Core theme CSS (includes Bootstrap)-->
    <link href="css/styles.css?v=<?= filemtime(__DIR__ . '/css/styles.css') ?>" rel="stylesheet" />
</head>

<body class="d-flex flex-column min-vh-100">
    <!-- Navigation-->
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container px-4 px-lg-5">
            <a class="navbar-brand" href="index.php">
                <img class="navbar-brand-logo" src="assets/logo-modo-diario.png" alt="Modo Diario" width="168"
                    height="56">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Abrir menú"><span class="navbar-toggler-icon"></span></button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-4">
                    <li class="nav-item"><a class="nav-link <?php if ($pagina === null)
                        print 'active'; ?>" aria-current="page" href="index.php">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link <?php if ($pagina === 'contacta')
                        print 'active'; ?>" href="index.php?p=contacta">Conócenos</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle <?php if (in_array($pagina, ['tienda', 'informacion-producto'], true))
                            print 'active'; ?>" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">Tienda</a>
                        <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                            <li><a class="dropdown-item" href="index.php?p=tienda">Todos los Productos</a></li>
                            <li>
                                <hr class="dropdown-divider" />
                            </li>
                            <li><a class="dropdown-item" href="index.php?p=tienda&f=populares">Productos Populares</a>
                            </li>
                            <li><a class="dropdown-item" href="index.php?p=tienda&f=ofertas">Productos en Oferta</a>
                            </li>
                            <li>
                                <hr class="dropdown-divider" />
                            </li>
                            <li>
                                <h6 class="dropdown-header">Categorías</h6>
                            </li>
                            <?php foreach (categorias_todas($conexion) as $cat): ?>
                                <li><a class="dropdown-item"
                                        href="index.php?p=tienda&c=<?= (int) $cat['id'] ?>"><?= e($cat['nombre']) ?></a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </li>
                    <?php if (es_admin()): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle <?php if (in_array($pagina, $requiere_admin, true))
                                print 'active'; ?>" id="adminDropdown" href="#" role="button" data-bs-toggle="dropdown"
                                aria-expanded="false">Administración</a>
                            <ul class="dropdown-menu" aria-labelledby="adminDropdown">
                                <li><a class="dropdown-item" href="index.php?p=admin">Productos</a></li>
                                <li><a class="dropdown-item" href="index.php?p=admin-categorias">Categorías</a></li>
                                <li><a class="dropdown-item" href="index.php?p=admin-pedidos">Pedidos</a></li>
                                <li><a class="dropdown-item" href="index.php?p=admin-indicadores">Indicadores</a></li>
                            </ul>
                        </li>
                    <?php endif; ?>
                </ul>

                <!-- Buscador -->
                <form class="d-flex me-lg-3 mb-2 mb-lg-0" action="index.php" method="GET" role="search">
                    <input type="hidden" name="p" value="tienda">
                    <input class="form-control form-control-sm me-1" type="search" name="q"
                        placeholder="Buscar productos" aria-label="Buscar"
                        value="<?= e($pagina === 'tienda' ? ($_GET['q'] ?? '') : '') ?>">
                    <button class="btn btn-sm btn-outline-dark" type="submit" aria-label="Buscar"><i
                            class="bi-search"></i></button>
                </form>

                <div class="d-flex align-items-center gap-2">

                    <!-- Botón modo claro / oscuro -->
                    <button id="boton-tema" class="btn btn-outline-dark btn-sm" type="button" aria-label="Cambiar tema">

                        <i class="bi <?= $tema === 'oscuro' ? 'bi-sun-fill' : 'bi-moon-fill' ?>"></i>

                        <span id="texto-tema">
                            <?= $tema === 'oscuro' ? 'Modo claro' : 'Modo oscuro' ?>
                        </span>

                    </button>
                    <?php if (usuario_logueado()): ?>
                        <div class="dropdown">
                            <button class="btn btn-link text-dark text-decoration-none dropdown-toggle" type="button"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <i
                                    class="bi-person-circle me-1"></i><?= e($_SESSION['user_nombre'] ?: $_SESSION['user_email']) ?>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="index.php?p=mis-pedidos">Mis pedidos</a></li>
                                <li>
                                    <hr class="dropdown-divider" />
                                </li>
                                <li>
                                    <form action="actions.php" method="POST">
                                        <?= csrf_campo() ?>
                                        <input type="hidden" name="action" value="logout">
                                        <button class="dropdown-item" type="submit">Cerrar sesión</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    <?php else: ?>
                        <a class="btn btn-link text-dark text-decoration-none" href="index.php?p=login"><i
                                class="bi-person me-1"></i>Entrar</a>
                    <?php endif; ?>

                    <a class="btn btn-outline-dark" href="index.php?p=carrito">
                        <i class="bi-cart-fill me-1"></i>
                        Carrito
                        <span class="badge bg-dark text-white ms-1 rounded-pill"><?= carrito_contar() ?></span>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Mensajes flash -->
    <?php foreach (obtener_flashes() as $f): ?>
        <div class="container px-4 px-lg-5 mt-3">
            <div class="alert alert-<?= e($f['tipo']) ?> alert-dismissible fade show mb-0" role="alert">
                <?= e($f['mensaje']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
            </div>
        </div>
    <?php endforeach; ?>

    <!-- Contenidos propios de la página-->
    <main class="flex-grow-1">
        <?php
        switch ($pagina) {
            case null:
                include 'presenta-shop.html';
                include 'categories-section.php';
                $titulo_seccion = 'Productos destacados';
                include 'products-section.php';
                break;
            case 'informacion-producto':
                include 'product-item.php';
                break;
            case 'tienda':
                include 'products-section.php';
                break;
            case 'contacta':
                include 'contact-us.php';
                break;
            case 'solicitud-recibida':
                include 'solicitud-recibida.html';
                break;
            case 'carrito':
                include 'cart.php';
                break;
            case 'checkout':
                include 'checkout.php';
                break;
            case 'login':
                include 'login.php';
                break;
            case 'registro':
                include 'register.php';
                break;
            case 'mis-pedidos':
                include 'my-orders.php';
                break;
            case 'pedido':
                include 'order-detail.php';
                break;
            case 'admin':
                include 'admin-products.php';
                break;
            case 'admin-pedidos':
                include 'admin-orders.php';
                break;
            case 'admin-categorias':
                include 'admin-categories.php';
                break;
            case 'admin-indicadores':
                include 'admin-indicators.php';
                break;
            default:
                include 'error-404.html';
        }
        ?>
    </main>

    <!-- Footer-->
    <footer class="py-5 bg-dark">
        <div class="container">
            <p class="m-0 text-center text-white">Copyright &copy; Modo Diario <?= date('Y') ?></p>
        </div>
    </footer>
    <!-- Bootstrap core JS-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Core theme JS-->
    <script src="./js/scripts.js?v=<?= filemtime(__DIR__ . '/js/scripts.js') ?>"></script>

    <?php
    // Cerramos la conexión al final (en PDO basta con asignar null)
    $conexion = null;
    ?>
</body>

</html>
