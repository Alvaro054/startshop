<?php
/*
  Version   : 2.0
  Autor     : Gabriel S. (base) / StartShop
  Fecha     : 30 Noviembre 2026

  Archivo de conexión a la base de datos usando PDO.
  IMPORTANTE: este archivo NO debe imprimir nada (ni HTML ni espacios)
  para que header() funcione después en las páginas que lo incluyen.
*/

// 1. Credenciales (valores por defecto de XAMPP)
$db_host    = 'localhost';
$db_usuario = 'root';
$db_pass    = '';          // XAMPP: vacía  |  MAMP: 'root'
$db_nombre  = 'startshop';
$charset    = 'utf8mb4';

// 2. Crear la conexión PDO
try {
    $conexion = new PDO(
        "mysql:host=$db_host;dbname=$db_nombre;charset=$charset",
        $db_usuario,
        $db_pass,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Los errores lanzan excepciones
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Filas como arrays asociativos
            PDO::ATTR_EMULATE_PREPARES   => false,                  // Consultas preparadas reales
        ]
    );
} catch (PDOException $e) {
    // En desarrollo mostramos el error; en producción pondríamos un mensaje genérico.
    die('Error de conexión: ' . $e->getMessage());
}
