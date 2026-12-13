<?php
/*
  Version   : 3.0
  Fecha     : 30 Noviembre 2026

  actions.php: controlador de ACCIONES.
  Recibe todos los formularios (POST) por el campo "action",
  valida, actualiza BD o sesión y redirige (POST-Redirect-GET).
*/
session_start();
require_once 'conexion.php';
require_once 'funciones.php';

// Solo aceptamos POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigir('index.php');
}

// Comprobación CSRF en todas las acciones
if (!csrf_valido($_POST['csrf'] ?? null)) {
    flash('La sesión ha caducado o el formulario no es válido. Inténtalo de nuevo.', 'danger');
    redirigir('index.php');
}

$action = $_POST['action'] ?? '';

switch ($action) {

    // =================================================================
    // CARRITO
    // =================================================================
    case 'cart_add':
        $id = (int)($_POST['id'] ?? 0);
        $cantidad = max(1, (int)($_POST['cantidad'] ?? 1));

        $stmt = $conexion->prepare('SELECT id, nombre, stock FROM productos WHERE id = ? AND activo = 1');
        $stmt->execute([$id]);
        $producto = $stmt->fetch();

        if (!$producto) {
            flash('El producto no existe o no está disponible.', 'danger');
            redirigir('index.php?p=tienda');
        }

        $ya_en_carrito = $_SESSION['carrito'][$id] ?? 0;
        $nueva_cantidad = $ya_en_carrito + $cantidad;

        if ($nueva_cantidad > $producto['stock']) {
            flash('Solo quedan ' . $producto['stock'] . ' unidades de "' . $producto['nombre'] . '".', 'warning');
            redirigir('index.php?p=informacion-producto&id=' . $id);
        }

        $_SESSION['carrito'][$id] = $nueva_cantidad;
        flash('"' . $producto['nombre'] . '" añadido al carrito.');
        redirigir('index.php?p=carrito');

    case 'cart_update':
        $id = (int)($_POST['id'] ?? 0);
        $cantidad = (int)($_POST['cantidad'] ?? 0);

        if (isset($_SESSION['carrito'][$id])) {
            if ($cantidad <= 0) {
                unset($_SESSION['carrito'][$id]);
            } else {
                $stmt = $conexion->prepare('SELECT stock FROM productos WHERE id = ?');
                $stmt->execute([$id]);
                $stock = (int)$stmt->fetchColumn();
                if ($cantidad > $stock) {
                    $cantidad = $stock;
                    flash('Cantidad ajustada al stock disponible (' . $stock . ').', 'warning');
                }
                $_SESSION['carrito'][$id] = $cantidad;
            }
        }
        redirigir('index.php?p=carrito');

    case 'cart_remove':
        $id = (int)($_POST['id'] ?? 0);
        unset($_SESSION['carrito'][$id]);
        flash('Producto eliminado del carrito.', 'info');
        redirigir('index.php?p=carrito');

    case 'cart_empty':
        unset($_SESSION['carrito']);
        flash('Carrito vaciado.', 'info');
        redirigir('index.php?p=carrito');

    // =================================================================
    // USUARIOS: registro, login, logout
    // =================================================================
    case 'register':
        $nombre   = trim($_POST['nombre'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $password2 = $_POST['password2'] ?? '';

        if ($nombre === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
            flash('Revisa los datos: nombre obligatorio, email válido y contraseña de al menos 6 caracteres.', 'danger');
            redirigir('index.php?p=registro');
        }
        if ($password !== $password2) {
            flash('Las contraseñas no coinciden.', 'danger');
            redirigir('index.php?p=registro');
        }

        try {
            $stmt = $conexion->prepare('INSERT INTO usuarios (nombre, email, password) VALUES (?, ?, ?)');
            $stmt->execute([$nombre, $email, password_hash($password, PASSWORD_DEFAULT)]);
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) { // Email duplicado (índice UNIQUE)
                flash('Ese correo ya está registrado.', 'danger');
                redirigir('index.php?p=registro');
            }
            throw $e;
        }

        // Iniciamos sesión directamente tras registrarse
        session_regenerate_id(true);
        $_SESSION['user_id']     = (int)$conexion->lastInsertId();
        $_SESSION['user_email']  = $email;
        $_SESSION['user_nombre'] = $nombre;
        $_SESSION['user_rol']    = 'cliente';
        flash('¡Bienvenido/a, ' . $nombre . '! Tu cuenta se ha creado correctamente.');
        redirigir(!empty($_SESSION['carrito']) ? 'index.php?p=checkout' : 'index.php');

    case 'login':
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $stmt = $conexion->prepare('SELECT id, nombre, email, password, rol FROM usuarios WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true); // Evita la fijación de sesión
            $_SESSION['user_id']     = (int)$user['id'];
            $_SESSION['user_email']  = $user['email'];
            $_SESSION['user_nombre'] = $user['nombre'];
            $_SESSION['user_rol']    = $user['rol'];
            flash('Hola de nuevo, ' . ($user['nombre'] ?: $user['email']) . '.');

            if ($user['rol'] === 'admin') {
                redirigir('index.php?p=admin');
            }
            redirigir(!empty($_SESSION['carrito']) ? 'index.php?p=checkout' : 'index.php');
        }

        flash('Credenciales incorrectas.', 'danger');
        redirigir('index.php?p=login');

    case 'logout':
        // Conservamos solo el carrito; el resto de la sesión se borra
        $carrito = $_SESSION['carrito'] ?? [];
        $_SESSION = [];
        session_regenerate_id(true);
        $_SESSION['carrito'] = $carrito;
        flash('Has cerrado sesión.', 'info');
        redirigir('index.php');

    // =================================================================
    // PEDIDOS (checkout)
    // =================================================================
    case 'order_create':
        if (!usuario_logueado()) {
            flash('Inicia sesión para finalizar la compra.', 'warning');
            redirigir('index.php?p=login');
        }

        $direccion = trim($_POST['direccion'] ?? '');
        $telefono  = trim($_POST['telefono'] ?? '');
        if ($direccion === '' || $telefono === '') {
            flash('La dirección y el teléfono son obligatorios.', 'danger');
            redirigir('index.php?p=checkout');
        }

        $carrito = $_SESSION['carrito'] ?? [];
        if (!$carrito) {
            flash('Tu carrito está vacío.', 'warning');
            redirigir('index.php?p=carrito');
        }

        try {
            $conexion->beginTransaction();

            // Leemos y bloqueamos los productos (FOR UPDATE) para que nadie cambie el stock a la vez
            $sel = $conexion->prepare('SELECT * FROM productos WHERE id = ? AND activo = 1 FOR UPDATE');
            $lineas = [];
            $total = 0.0;
            foreach ($carrito as $id => $cantidad) {
                $sel->execute([$id]);
                $producto = $sel->fetch();
                if (!$producto) {
                    throw new RuntimeException('Un producto de tu carrito ya no está disponible.');
                }
                if ($cantidad > $producto['stock']) {
                    throw new RuntimeException('No hay stock suficiente de "' . $producto['nombre'] . '" (quedan ' . $producto['stock'] . ').');
                }
                $precio_unit = precio_final($producto);
                $lineas[] = [$id, $cantidad, $precio_unit];
                $total += $precio_unit * $cantidad;
            }

            // 1) Cabecera del pedido
            $stmt = $conexion->prepare('INSERT INTO pedidos (usuario_id, total, estado, direccion, telefono) VALUES (?, ?, ?, ?, ?)');
            $stmt->execute([$_SESSION['user_id'], $total, 'pendiente', $direccion, $telefono]);
            $pedido_id = (int)$conexion->lastInsertId();

            // 2) Líneas + 3) descuento de stock
            $ins = $conexion->prepare('INSERT INTO pedido_lineas (pedido_id, producto_id, cantidad, precio_unitario) VALUES (?, ?, ?, ?)');
            $upd = $conexion->prepare('UPDATE productos SET stock = stock - ? WHERE id = ?');
            foreach ($lineas as [$id, $cantidad, $precio_unit]) {
                $ins->execute([$pedido_id, $id, $cantidad, $precio_unit]);
                $upd->execute([$cantidad, $id]);
            }

            $conexion->commit();
        } catch (RuntimeException $e) {
            $conexion->rollBack();
            flash($e->getMessage(), 'danger');
            redirigir('index.php?p=carrito');
        } catch (PDOException $e) {
            $conexion->rollBack();
            flash('No se pudo registrar el pedido. Inténtalo más tarde.', 'danger');
            redirigir('index.php?p=checkout');
        }

        unset($_SESSION['carrito']);
        flash('¡Pedido nº ' . $pedido_id . ' realizado con éxito!');
        redirigir('index.php?p=pedido&id=' . $pedido_id);

    // =================================================================
    // ADMINISTRACIÓN (solo rol admin)
    // =================================================================
    case 'product_save':
    case 'product_toggle':
    case 'order_status':
    case 'category_save':
    case 'category_delete':
        if (!es_admin()) {
            flash('Acceso restringido a administradores.', 'danger');
            redirigir('index.php?p=login');
        }

        if ($action === 'product_toggle') {
            $id = (int)($_POST['id'] ?? 0);
            $stmt = $conexion->prepare('UPDATE productos SET activo = 1 - activo WHERE id = ?');
            $stmt->execute([$id]);
            flash('Visibilidad del producto actualizada.', 'info');
            redirigir('index.php?p=admin');
        }

        if ($action === 'order_status') {
            $id = (int)($_POST['id'] ?? 0);
            $estado = $_POST['estado'] ?? '';
            if (in_array($estado, ['pendiente', 'pagado', 'enviado', 'cancelado','entregado'], true)) {
                $stmt = $conexion->prepare('UPDATE pedidos SET estado = ? WHERE id = ?');
                $stmt->execute([$estado, $id]);
                flash('Estado del pedido ' . $id . ' actualizado a "' . $estado . '".');
            }
            redirigir('index.php?p=admin-pedidos');
        }

        if ($action === 'category_save') {
            $id = (int)($_POST['id'] ?? 0);
            $nombre = trim($_POST['nombre'] ?? '');
            $descripcion = trim($_POST['descripcion'] ?? '');
            $descripcion = $descripcion === '' ? null : $descripcion;
            if ($nombre === '') {
                flash('El nombre de la categoría es obligatorio.', 'danger');
                redirigir('index.php?p=admin-categorias');
            }
            try {
                if ($id > 0) {
                    $conexion->prepare('UPDATE categorias SET nombre = ?, descripcion = ? WHERE id = ?')->execute([$nombre, $descripcion, $id]);
                    flash('Categoría actualizada.');
                } else {
                    $conexion->prepare('INSERT INTO categorias (nombre, descripcion) VALUES (?, ?)')->execute([$nombre, $descripcion]);
                    flash('Categoría creada.');
                }
            } catch (PDOException $e) {
                if ($e->getCode() == 23000) {
                    flash('Ya existe una categoría con ese nombre.', 'danger');
                    redirigir('index.php?p=admin-categorias' . ($id > 0 ? '&edit=' . $id : ''));
                }
                throw $e;
            }
            redirigir('index.php?p=admin-categorias');
        }

        if ($action === 'category_delete') {
            // ON DELETE SET NULL: sus productos quedan "sin categoría"
            $id = (int)($_POST['id'] ?? 0);
            $conexion->prepare('DELETE FROM categorias WHERE id = ?')->execute([$id]);
            flash('Categoría eliminada. Sus productos han quedado sin categoría.', 'info');
            redirigir('index.php?p=admin-categorias');
        }

        // ----- product_save: alta o edición -----
        $id          = (int)($_POST['id'] ?? 0);
        $nombre      = trim($_POST['nombre'] ?? '');
        $referencia  = trim($_POST['referencia'] ?? '');
        $precio      = str_replace(',', '.', trim($_POST['precio'] ?? ''));
        $rebajado    = str_replace(',', '.', trim($_POST['precio_rebajado'] ?? ''));
        $descripcion = trim($_POST['descripcion'] ?? '');
        $valoracion  = (float)str_replace(',', '.', $_POST['valoracion'] ?? '0');
        $stock       = max(0, (int)($_POST['stock'] ?? 0));
        $activo      = isset($_POST['activo']) ? 1 : 0;
        $categoria   = (int)($_POST['categoria_id'] ?? 0);
        $categoria   = $categoria > 0 ? $categoria : null; // 0 = sin categoría
        $volver      = 'index.php?p=admin' . ($id > 0 ? '&edit=' . $id : '');

        // Validaciones
        if ($nombre === '' || !is_numeric($precio) || $precio < 0) {
            flash('Nombre y precio (número positivo) son obligatorios.', 'danger');
            redirigir($volver);
        }
        $rebajado = ($rebajado === '') ? null : $rebajado;
        if ($rebajado !== null && (!is_numeric($rebajado) || $rebajado <= 0 || $rebajado >= $precio)) {
            flash('El precio rebajado debe ser un número mayor que 0 y menor que el precio normal.', 'danger');
            redirigir($volver);
        }
        // Control de estrellas (consejo del archivo de pasos)
        if ($valoracion > 5) { $valoracion = 5; }
        if ($valoracion < 0) { $valoracion = 0; }

        // Imagen (opcional)
        $imagen = null;
        if (!empty($_FILES['imagen']['name']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
            $permitidas = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp'];
            $ext  = strtolower(pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION));
            $info = @getimagesize($_FILES['imagen']['tmp_name']);
            if (!isset($permitidas[$ext]) || !$info || $info['mime'] !== $permitidas[$ext] || $_FILES['imagen']['size'] > 2 * 1024 * 1024) {
                flash('Imagen no válida (jpg, png o webp, máximo 2 MB).', 'danger');
                redirigir($volver);
            }
            $imagen = 'prod-' . bin2hex(random_bytes(8)) . '.' . $ext;
            if (!is_dir(__DIR__ . '/img/productos')) {
                mkdir(__DIR__ . '/img/productos', 0775, true);
            }
            move_uploaded_file($_FILES['imagen']['tmp_name'], __DIR__ . '/img/productos/' . $imagen);
        }

        try {
            if ($id > 0) {
                // Actualización
                $sql = 'UPDATE productos SET nombre=?, precio=?, precio_rebajado=?, descripcion=?, valoracion=?, stock=?, activo=?, categoria_id=?'
                     . ($referencia !== '' ? ', referencia=?' : '')
                     . ($imagen ? ', imagen=?' : '')
                     . ' WHERE id=?';
                $params = [$nombre, $precio, $rebajado, $descripcion, $valoracion, $stock, $activo, $categoria];
                if ($referencia !== '') { $params[] = $referencia; }
                if ($imagen) { $params[] = $imagen; }
                $params[] = $id;
                $conexion->prepare($sql)->execute($params);
                flash('Producto actualizado.');
            } else {
                // Alta: si no hay referencia, ponemos una temporal y la generamos con el id
                $ref_temporal = $referencia !== '' ? $referencia : 'TMP-' . bin2hex(random_bytes(6));
                $stmt = $conexion->prepare('INSERT INTO productos (referencia, nombre, precio, precio_rebajado, descripcion, valoracion, imagen, stock, activo, categoria_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
                $stmt->execute([$ref_temporal, $nombre, $precio, $rebajado, $descripcion, $valoracion, $imagen, $stock, $activo, $categoria]);
                $nuevo_id = (int)$conexion->lastInsertId();
                if ($referencia === '') {
                    $ref = 'SKU: BST-' . str_pad((string)$nuevo_id, 3, '0', STR_PAD_LEFT);
                    $conexion->prepare('UPDATE productos SET referencia=? WHERE id=?')->execute([$ref, $nuevo_id]);
                }
                flash('Producto creado correctamente.');
            }
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                flash('Ya existe un producto con esa referencia.', 'danger');
                redirigir($volver);
            }
            throw $e;
        }
        redirigir('index.php?p=admin');

    // =================================================================
    // CONTACTO
    // =================================================================
    case 'contact':
        $nombre = $_POST['nombre'] ?? '';
        $apellidos = $_POST['apellidos'] ?? '';
        $email = $_POST['email'] ?? '';
        $mensaje = $_POST['comentarios'] ?? '';

        if (!is_string($nombre) || !is_string($apellidos) || !is_string($email) || !is_string($mensaje)) {
            flash('Revisa los datos de la consulta.', 'danger');
            redirigir('index.php?p=contacta');
        }

        $nombre = trim($nombre);
        $apellidos = trim($apellidos);
        $email = trim($email);
        $mensaje = trim($mensaje);

        if ($nombre === '' || $apellidos === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $mensaje === '') {
            flash('Rellena nombre, apellidos, correo válido y mensaje.', 'danger');
            redirigir('index.php?p=contacta');
        }

        try {
            $stmt = $conexion->prepare('INSERT INTO consultas (nombre, apellidos, email, mensaje) VALUES (?, ?, ?, ?)');
            $stmt->execute([$nombre, $apellidos, $email, $mensaje]);
        } catch (PDOException $e) {
            flash('No se pudo guardar tu consulta. Inténtalo de nuevo.', 'danger');
            redirigir('index.php?p=contacta');
        }
        redirigir('index.php?p=solicitud-recibida');

    default:
        redirigir('index.php');
}
