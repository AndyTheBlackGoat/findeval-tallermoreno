<?php
// Acceso al panel del taller
include_once __DIR__ . '/db.php';

ini_set('session.use_only_cookies', '1');
ini_set('session.use_strict_mode', '1');
ini_set('session.use_trans_sid', '0');
session_start();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (is_string($email) && is_string($password)
        && filter_var($email, FILTER_VALIDATE_EMAIL)
        && strlen($email) <= 254
        && $password !== ''
        && strlen($password) <= 1024) {

        // MD5 temporal hasta migrar las contraseñas de MySQL.
        $password = md5($password);

        $stmt = mysqli_prepare($conn, "SELECT id, nombre, email FROM personal WHERE email = ? AND password = ?");
        mysqli_stmt_bind_param($stmt, "ss", $email, $password);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);

        if ($fila = mysqli_fetch_assoc($res)) {
            if (!session_regenerate_id(true)) {
                http_response_code(500);
                exit('Error interno del servidor.');
            }

            $_SESSION = [];
            $_SESSION['usuario'] = $fila['nombre'];
            $_SESSION['usuario_id'] = $fila['id'];
            mysqli_stmt_close($stmt);
            header('Location: panel.php');
            exit;
        }

        mysqli_stmt_close($stmt);
    }

    $error = 'Credenciales incorrectas';
}
?>
<!DOCTYPE html>
<html lang="es">
<head><meta charset="utf-8"><title>Acceso — Taller Moreno</title></head>
<body>
  <h2>Panel del taller — acceso</h2>
  <?php if ($error) { echo '<p style="color:red">' . htmlspecialchars($error, ENT_QUOTES, 'UTF-8') . '</p>'; } ?>
  <form method="post" action="login.php">
    Email: <input type="text" name="email"><br><br>
    Clave: <input type="password" name="password"><br><br>
    <button type="submit">Entrar</button>
  </form>
  <p>Terminal del mostrador: <a href="/panel.php">entrar directo</a></p>
</body>
</html>
