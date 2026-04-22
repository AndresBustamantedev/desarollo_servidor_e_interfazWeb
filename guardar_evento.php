<?php
require_once __DIR__ . '/includes/auth.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: crear_evento.php');
    exit;
}

$nombre = trim($_POST['nombre'] ?? '');
$fecha = trim($_POST['fecha'] ?? '');
$descripcion = trim($_POST['descripcion'] ?? '');
$lugar = trim($_POST['lugar'] ?? '');
$capacidadRaw = trim($_POST['capacidad'] ?? '');

$errores = [];
if ($nombre === '') {
    $errores[] = 'El nombre es obligatorio.';
}
if ($fecha === '') {
    $errores[] = 'La fecha es obligatoria.';
}

$capacidad = null;
if ($capacidadRaw !== '') {
    if (!ctype_digit($capacidadRaw)) {
        $errores[] = 'La capacidad debe ser un número entero.';
    } else {
        $capacidad = (int)$capacidadRaw;
    }
}

if (!empty($errores)) {
    set_old([
        'nombre' => $nombre,
        'fecha' => $fecha,
        'descripcion' => $descripcion,
        'lugar' => $lugar,
        'capacidad' => $capacidadRaw,
    ]);
    set_flash('danger', implode(' ', $errores));
    header('Location: crear_evento.php');
    exit;
}

require_once __DIR__ . '/config/conexion.php';

$sql = 'INSERT INTO eventos (nombre, fecha, descripcion, lugar, capacidad) VALUES (:nombre, :fecha, :descripcion, :lugar, :capacidad)';
$stmt = $pdo->prepare($sql);
$stmt->execute([
    ':nombre' => $nombre,
    ':fecha' => $fecha,
    ':descripcion' => $descripcion !== '' ? $descripcion : null,
    ':lugar' => $lugar !== '' ? $lugar : null,
    ':capacidad' => $capacidad,
]);

set_flash('success', 'Evento creado correctamente.');
header('Location: eventos.php');
exit;

