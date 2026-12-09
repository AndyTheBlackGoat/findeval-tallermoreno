<?php
// Subida de fotografías del vehículo que trae el cliente
session_start();
include_once __DIR__ . '/config.php';

if (empty($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}

// Proteccion CSRF
$_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));

$mensaje = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['foto'])) {
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals($_SESSION['csrf_token'], $token)) {
        http_response_code(403);
        exit('Solicitud no autorizada.');
    }

    $foto = $_FILES['foto'];

    // Validar archivo y tamaño
    if ($foto['error'] !== UPLOAD_ERR_OK || !is_string($foto['tmp_name'])
        || !is_string($foto['name']) || !is_uploaded_file($foto['tmp_name'])
        || $foto['size'] <= 0 || $foto['size'] > 5 * 1024 * 1024) {
        http_response_code(400);
        exit('Archivo no valido.');
    }

    // Validar formato y contenido
    $tipos = ['image/jpeg' => ['jpg', 'jpeg'], 'image/png' => ['png'], 'image/webp' => ['webp']];
    $extension = strtolower(pathinfo($foto['name'], PATHINFO_EXTENSION));
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($foto['tmp_name']);
    $imagen = @getimagesize($foto['tmp_name']);

    if (!isset($tipos[$mime]) || !in_array($extension, $tipos[$mime], true)
        || $imagen === false || $imagen['mime'] !== $mime) {
        http_response_code(400);
        exit('Formato de imagen no permitido.');
    }

    // Evitar sobrescrituras
    do {
        $destino = RUTA_UPLOADS . '/' . bin2hex(random_bytes(16)) . '.' . $extension;
    } while (file_exists($destino));

    if (move_uploaded_file($foto['tmp_name'], $destino)) {
        chmod($destino, 0640);
        $mensaje = 'Foto guardada: ' . htmlspecialchars($foto['name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    } else {
        $mensaje = 'No se pudo guardar la foto';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head><meta charset="utf-8"><title>Subir foto — Taller Moreno</title></head>
<body>
  <h2>Foto del vehiculo</h2>
  <?php if ($mensaje) { echo '<p>' . $mensaje . '</p>'; } ?>
  <form method="post" action="subir.php" enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>">
    <input type="file" name="foto" accept="image/*">
    <button type="submit">Guardar</button>
  </form>
  <p><a href="panel.php">Volver al panel</a></p>
</body>
</html>