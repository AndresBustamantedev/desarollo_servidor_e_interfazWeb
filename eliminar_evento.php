<?php
require_once __DIR__ . '/includes/auth.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: eventos.php');
    exit;
}

$id = (int)($_POST['id'] ?? 0);
if ($id <= 0) {
    set_flash('danger', 'ID inválido.');
    header('Location: eventos.php');
    exit;
}

require_once __DIR__ . '/config/conexion.php';

$stmt = $pdo->prepare('DELETE FROM eventos WHERE id = :id');
$stmt->execute([':id' => $id]);

set_flash('info', 'Evento eliminado.');
header('Location: eventos.php');
exit;

