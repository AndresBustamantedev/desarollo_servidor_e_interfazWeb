<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function is_logged_in()
{
    return isset($_SESSION['usuario']) && trim($_SESSION['usuario']) !== '';
}

function require_login()
{
    if (!is_logged_in()) {
        set_flash('warning', 'Debes iniciar sesión para continuar.');
        header('Location: login.php');
        exit;
    }
}

function set_flash($type, $message)
{
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message,
    ];
}

function get_flash()
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

function set_old($data)
{
    $_SESSION['old'] = $data;
}

function get_old()
{
    $old = [];
    if (isset($_SESSION['old']) && is_array($_SESSION['old'])) {
        $old = $_SESSION['old'];
    }

    unset($_SESSION['old']);
    return $old;
}

function e($value)
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

