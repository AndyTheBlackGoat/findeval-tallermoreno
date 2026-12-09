<?php
// Descarga de presupuestos (PDF/texto) generados por el taller
session_start();

include_once __DIR__ . '/config.php';

// Comprobar que el usuario ha iniciado sesion
if (empty($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}

$archivo = $_GET['f'] ?? 'PRES-2026-001.txt';

// Validar el nombre y la extension del archivo
if (!is_string($archivo)
    || !preg_match('/\A[a-zA-Z0-9_-]+\.(txt|pdf)\z/i', $archivo)) {
    http_response_code(400);
    exit('Nombre de archivo no valido.');
}

// Comprobar que el archivo pertenece al directorio de presupuestos
$directorio = realpath(RUTA_PRESUPUESTOS);
$ruta = realpath(RUTA_PRESUPUESTOS . '/' . $archivo);

if ($directorio === false || $ruta === false
    || dirname($ruta) !== $directorio
    || !is_file($ruta) || !is_readable($ruta)) {
    http_response_code(404);
    exit('Presupuesto no encontrado.');
}

// Establecer el tipo de contenido
$extension = strtolower(pathinfo($archivo, PATHINFO_EXTENSION));

header('Content-Type: ' . ($extension === 'pdf'
    ? 'application/pdf'
    : 'text/plain; charset=UTF-8'));

header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');

readfile($ruta);