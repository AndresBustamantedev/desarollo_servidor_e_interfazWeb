<?php
require_once __DIR__ . '/includes/auth.php';

session_unset();
session_destroy();

session_start();
set_flash('info', 'Sesión cerrada correctamente.');
header('Location: login.php');
exit;

