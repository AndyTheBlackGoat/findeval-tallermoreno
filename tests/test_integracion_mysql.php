
<?php
// Pruebas de integracion PHP y MySQL - Taller Moreno S.L.
// Ejecutar desde Ubuntu con el usuario www-data.

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit;
}

require_once '/var/www/tallermoreno/db.php';
require_once '/var/www/tallermoreno/tarifas.php';

$correctas = 0;
$fallidas = 0;

function comprobar($descripcion, $resultado) {
    global $correctas, $fallidas;

    if ($resultado) {
        echo "[OK] $descripcion\n";
        $correctas++;
    } else {
        echo "[ERROR] $descripcion\n";
        $fallidas++;
    }
}

echo "=== INTEGRACION PHP Y MYSQL ===\n\n";

comprobar('Conexion PHP con MySQL', $conn instanceof mysqli);

$usuario = mysqli_query($conn, "SELECT CURRENT_USER()")->fetch_row()[0];

comprobar(
    'Usuario de base de datos correcto',
    $usuario === 'tallermoreno@localhost'
);

comprobar(
    'Codificacion utf8mb4',
    mysqli_character_set_name($conn) === 'utf8mb4'
);

foreach (['personal' => 2, 'clientes' => 3, 'citas' => 3] as $tabla => $esperado) {
    $total = mysqli_query($conn, "SELECT COUNT(*) FROM $tabla")->fetch_row()[0];

    comprobar(
        "Consulta de $tabla ($total registros)",
        (int)$total === $esperado
    );
}

echo "\n=== SEGURIDAD DE CREDENCIALES ===\n\n";

$usuarios = mysqli_query($conn, "SELECT nombre, password FROM personal");

while ($fila = mysqli_fetch_assoc($usuarios)) {
    $info = password_get_info($fila['password']);

    comprobar(
        'Hash Argon2id de ' . $fila['nombre'],
        $info['algoName'] === 'argon2id'
    );
}

echo "\n=== INTEGRACION DE TARIFAS ===\n\n";

$citas = mysqli_query($conn, "SELECT id, tipo FROM citas");

$precios = [
    'frenos' => 118.00,
    'revision' => 73.00,
    'emision' => 63.00
];

while ($cita = mysqli_fetch_assoc($citas)) {
    $precio = calcular_precio($cita['tipo'], 60);

    comprobar(
        'Calculo de precio de cita ' . $cita['id'],
        isset($precios[$cita['tipo']]) &&
        abs($precio - $precios[$cita['tipo']]) < 0.00001
    );
}

echo "\n=== RESULTADO FINAL ===\n";
echo "Total: " . ($correctas + $fallidas) . "\n";
echo "Correctas: $correctas\n";
echo "Fallidas: $fallidas\n";

mysqli_close($conn);

exit($fallidas === 0 ? 0 : 1);
