<?php
require_once __DIR__ . '/includes/auth.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: eventos.php');
    exit;
}

$id = (int)($_POST['id'] ?? 0);
$nombre = trim($_POST['nombre'] ?? '');
$fecha = trim($_POST['fecha'] ?? '');
$descripcion = trim($_POST['descripcion'] ?? '');
$lugar = trim($_POST['lugar'] ?? '');
$capacidadRaw = trim($_POST['capacidad'] ?? '');

if ($id <= 0) {
    set_flash('danger', 'ID inválido.');
    header('Location: eventos.php');
    exit;
}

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
    header('Location: editar_evento.php?id=' . $id);
    exit;
}

require_once __DIR__ . '/config/conexion.php';

$sql = 'UPDATE eventos SET nombre = :nombre, fecha = :fecha, descripcion = :descripcion, lugar = :lugar, capacidad = :capacidad WHERE id = :id';
$stmt = $pdo->prepare($sql);
$stmt->execute([
    ':id' => $id,
    ':nombre' => $nombre,
    ':fecha' => $fecha,
    ':descripcion' => $descripcion !== '' ? $descripcion : null,
    ':lugar' => $lugar !== '' ? $lugar : null,
    ':capacidad' => $capacidad,
]);

set_flash('success', 'Evento actualizado correctamente.');
header('Location: eventos.php');
exit;

