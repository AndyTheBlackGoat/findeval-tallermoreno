<?php
// Panel de citas y presupuestos del taller
session_start();

include_once __DIR__ . '/db.php';
include_once __DIR__ . '/tarifas.php';


if (empty($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}

// Proteccion CSRF de los formularios del panel
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';

    if (!is_string($token) || !hash_equals($_SESSION['csrf_token'], $token)) {
        http_response_code(403);
        exit('Solicitud no autorizada.');
    }
}

// Cambio de estado de una cita (lo usa el encargado en el mostrador)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cita_id'], $_POST['estado'])) {
    $id = filter_var($_POST['cita_id'], FILTER_VALIDATE_INT);
    $estado = $_POST['estado'];

    $estados_validos = ['pendiente', 'en_taller', 'listo', 'entregado'];

    if ($id === false || $id <= 0 || !in_array($estado, $estados_validos, true)) {
        http_response_code(400);
        exit('Datos de cita no validos.');
    }

    $stmt = mysqli_prepare($conn, "UPDATE citas SET estado = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "si", $estado, $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

// Añadir una observación a una cita (el mecánico va apuntando sobre la marcha)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nota_id'], $_POST['nota'])) {
    $id = filter_var($_POST['nota_id'], FILTER_VALIDATE_INT);
    $nota = $_POST['nota'];

    if ($id === false || $id <= 0 || !is_string($nota)
        || trim($nota) === '' || mb_strlen($nota, 'UTF-8') > 2000) {
        http_response_code(400);
        exit('Datos de observacion no validos.');
    }

    $stmt = mysqli_prepare($conn, "UPDATE citas SET observaciones = CONCAT(COALESCE(observaciones, ''), ' ', ?) WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "si", $nota, $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

$res = mysqli_query($conn, 'SELECT c.id, c.fecha, c.matricula, c.tipo, c.estado, c.observaciones, cl.nombre AS cliente
                            FROM citas c JOIN clientes cl ON cl.id = c.cliente_id
                            ORDER BY c.fecha');
?>
<!DOCTYPE html>
<html lang="es">
<head><meta charset="utf-8"><title>Panel de citas — Taller Moreno</title></head>
<body>
  <h2>Citas de la semana — bienvenido, <?php echo htmlspecialchars($_SESSION['usuario'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></h2>
  <table border="1" cellpadding="6">
    <tr><th>Fecha</th><th>Cliente</th><th>Matrícula</th><th>Tipo</th><th>Precio</th><th>Estado</th><th>Observaciones</th></tr>
    <?php while ($fila = mysqli_fetch_assoc($res)) { ?>
    <tr>
      <td><?php echo htmlspecialchars($fila['fecha'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></td>
      <td><?php echo htmlspecialchars($fila['cliente'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></td>
      <td><?php echo htmlspecialchars($fila['matricula'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></td>
      <td><?php echo htmlspecialchars($fila['tipo'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></td>
      <td><?php echo calcular_precio($fila['tipo'], 60, 2); ?> EUR</td>
      <td><?php echo htmlspecialchars($fila['estado'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></td>
      <td><?php echo htmlspecialchars($fila['observaciones'] ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></td>
    </tr>
    <?php } ?>
  </table>

  <h3>Cambiar estado de una cita</h3>
  <form method="post" action="panel.php">
    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>">
    Cita nº: <input name="cita_id" size="4">
    Estado: <select name="estado"><option>pendiente</option><option>en_taller</option><option>listo</option><option>entregado</option></select>
    <button type="submit">Actualizar</button>
  </form>

  <h3>Añadir nota a una cita</h3>
  <form method="post" action="panel.php">
    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>">
    Cita nº: <input name="nota_id" size="4">
    Nota: <input name="nota" size="40">
    <button type="submit">Añadir nota</button>
  </form>

  <div><a href="subir.php">Subir foto del coche</a> · <a href="presupuesto.php">Ver presupuesto</a> · <a href="info.php">Estado del servidor</a> ·
    <form method="post" action="salir.php" style="display:inline;">
      <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>">
      <button type="submit" style="background:none;border:none;color:blue;text-decoration:underline;cursor:pointer;padding:0;font:inherit;">Salir</button>
    </form>
  </div>
</body>
</html>
