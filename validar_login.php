<?php
require_once __DIR__ . '/includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

$usuario = trim($_POST['usuario'] ?? '');
$password = trim($_POST['password'] ?? '');

if ($usuario === '' || $password === '') {
    set_flash('danger', 'Completa usuario y contraseña.');
    header('Location: login.php');
    exit;
}

$rutaUsuarios = __DIR__ . '/data/usuarios.txt';
if (!file_exists($rutaUsuarios)) {
    set_flash('danger', 'No se encontró data/usuarios.txt');
    header('Location: login.php');
    exit;
}

$lineas = file($rutaUsuarios, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
$valido = false;

foreach ($lineas as $linea) {
    $linea = trim($linea);
    if ($linea === '' || strpos($linea, ':') === false) {
        continue;
    }

    [$u, $p] = explode(':', $linea, 2);
    if ($usuario === trim($u) && $password === trim($p)) {
        $valido = true;
        break;
    }
}

if (!$valido) {
    set_flash('danger', 'Credenciales incorrectas.');
    header('Location: login.php');
    exit;
}

$_SESSION['usuario'] = $usuario;
set_flash('success', 'Bienvenido, ' . $usuario . '.');
header('Location: dashboard.php');
exit;

