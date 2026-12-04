<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    $_SESSION['mensaje'] = "No está logueado";
    header('Location: index.php');
    exit;
}
