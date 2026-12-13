<?php
/*
  Funciones auxiliares de StartShop.
  Requiere que la sesión ya esté iniciada (session_start()).
*/

// ---------------------------------------------------------------------
// Utilidades generales
// ---------------------------------------------------------------------

/** Escapa texto para pintarlo en HTML de forma segura. */
function e($texto): string
{
    return htmlspecialchars((string)($texto ?? ''), ENT_QUOTES, 'UTF-8');
}

/** Formatea un importe: 1234.5 -> "1.234,50 €" */
function precio($importe): string
{
    return number_format((float)$importe, 2, ',', '.') . ' €';
}

/** Redirige con código 303 (patrón POST-Redirect-GET) y termina. */
function redirigir(string $url): void
{
    header('Location: ' . $url, true, 303);
    exit;
}

/** Guarda un mensaje para mostrarlo en la siguiente página. Tipos: success, danger, warning, info */
function flash(string $mensaje, string $tipo = 'success'): void
{
    $_SESSION['flash'][] = ['tipo' => $tipo, 'mensaje' => $mensaje];
}

/** Devuelve y borra los mensajes pendientes. */
function obtener_flashes(): array
{
    $mensajes = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $mensajes;
}

// ---------------------------------------------------------------------
// Protección CSRF
// ---------------------------------------------------------------------

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

/** Campo oculto para incluir en cada formulario POST. */
function csrf_campo(): string
{
    return '<input type="hidden" name="csrf" value="' . csrf_token() . '">';
}

function csrf_valido(?string $token): bool
{
    return is_string($token) && hash_equals($_SESSION['csrf'] ?? '', $token);
}

// ---------------------------------------------------------------------
// Productos
// ---------------------------------------------------------------------

/** ¿Tiene el producto un precio rebajado válido? */
function esta_rebajado(array $producto): bool
{
    return !is_null($producto['precio_rebajado'])
        && $producto['precio_rebajado'] > 0
        && $producto['precio_rebajado'] < $producto['precio'];
}

/** Precio que realmente paga el cliente. */
function precio_final(array $producto): float
{
    return esta_rebajado($producto) ? (float)$producto['precio_rebajado'] : (float)$producto['precio'];
}

/** Ruta de la imagen del producto (o imagen genérica si no tiene). */
function imagen_producto(array $producto, string $tam = '450x300'): string
{
    if (!empty($producto['imagen']) && is_file(__DIR__ . '/img/productos/' . $producto['imagen'])) {
        return 'img/productos/' . rawurlencode($producto['imagen']);
    }
    return 'https://dummyimage.com/' . $tam . '/dee2e6/6c757d.jpg';
}

/** Pinta 5 estrellas (rellenas, media o vacías) según la valoración. */
function estrellas($valoracion): string
{
    $valoracion = max(0, min(5, (float)$valoracion));
    $html = '';
    for ($i = 1; $i <= 5; $i++) {
        if ($valoracion >= $i) {
            $html .= '<i class="bi-star-fill"></i>';
        } elseif ($valoracion >= $i - 0.5) {
            $html .= '<i class="bi-star-half"></i>';
        } else {
            $html .= '<i class="bi-star"></i>';
        }
    }
    return $html;
}

// ---------------------------------------------------------------------
// Usuarios y permisos
// ---------------------------------------------------------------------

function usuario_logueado(): bool
{
    return isset($_SESSION['user_id']);
}

function es_admin(): bool
{
    return ($_SESSION['user_rol'] ?? '') === 'admin';
}

// ---------------------------------------------------------------------
// Carrito (guardado en $_SESSION['carrito'] = [id_producto => cantidad])
// ---------------------------------------------------------------------

/** Número total de unidades en el carrito (para el contador del menú). */
function carrito_contar(): int
{
    return array_sum($_SESSION['carrito'] ?? []);
}

/**
 * Devuelve las líneas del carrito con los datos actuales de la BD.
 * Retorna ['lineas' => [...], 'total' => float]
 */
function carrito_detalle(PDO $conexion): array
{
    $carrito = $_SESSION['carrito'] ?? [];
    $lineas = [];
    $total = 0.0;

    if (!$carrito) {
        return ['lineas' => [], 'total' => 0.0];
    }

    // Construimos "?,?,?" según el número de productos
    $ids = array_keys($carrito);
    $marcadores = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $conexion->prepare("SELECT * FROM productos WHERE activo = 1 AND id IN ($marcadores)");
    $stmt->execute($ids);

    foreach ($stmt->fetchAll() as $producto) {
        $cantidad = $carrito[$producto['id']];
        $subtotal = precio_final($producto) * $cantidad;
        $lineas[] = [
            'producto' => $producto,
            'cantidad' => $cantidad,
            'subtotal' => $subtotal,
        ];
        $total += $subtotal;
    }

    return ['lineas' => $lineas, 'total' => $total];
}

// ---------------------------------------------------------------------
// Categorías y URLs del catálogo
// ---------------------------------------------------------------------

/** Todas las categorías con el número de productos visibles de cada una. */
function categorias_todas(PDO $conexion): array
{
    static $cache = null; // Solo consultamos una vez por petición
    if ($cache === null) {
        $cache = $conexion->query(
            'SELECT c.id, c.nombre, c.descripcion, COUNT(p.id) AS total
             FROM categorias c LEFT JOIN productos p ON p.categoria_id = c.id AND p.activo = 1
             GROUP BY c.id ORDER BY c.nombre'
        )->fetchAll();
    }
    return $cache;
}

/**
 * Construye una URL de la tienda conservando los filtros actuales (c, q, f)
 * y cambiando solo lo indicado. Ej.: url_tienda(['n' => 2]) -> index.php?p=tienda&c=3&n=2
 */
function url_tienda(array $cambios = []): string
{
    $params = ['p' => 'tienda'];
    foreach (['c', 'q', 'f'] as $clave) {
        if (isset($_GET[$clave]) && $_GET[$clave] !== '') {
            $params[$clave] = $_GET[$clave];
        }
    }
    foreach ($cambios as $clave => $valor) {
        if ($valor === null || $valor === '') {
            unset($params[$clave]);
        } else {
            $params[$clave] = $valor;
        }
    }
    return 'index.php?' . http_build_query($params);
}
