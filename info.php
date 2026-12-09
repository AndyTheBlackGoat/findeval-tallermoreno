<?php
// Estado del servidor para el soporte
session_start();

if (empty($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}

header('Content-Type: text/plain; charset=UTF-8');
header('Cache-Control: no-store');

echo "Estado del servidor: operativo\n";
echo "Servicio PHP: activo\n";