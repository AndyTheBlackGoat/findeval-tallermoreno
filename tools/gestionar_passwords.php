<?php
// Taller Moreno - Gestion segura de contrasenas.
// Herramienta de administracion exclusiva para CLI.

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit;
}

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$usuarios = [
    'jefe@tallermoreno.es',
    'mecanico@tallermoreno.es'
];

try {
    $passwords = [];

    foreach ($usuarios as $email) {
        $password = rtrim((string) fgets(STDIN), "\r\n");

        if (strlen($password) < 16 || strlen($password) > 1024) {
            throw new RuntimeException('Longitud de contrasena no valida.');
        }

        $passwords[$email] = $password;
    }

    if (count(array_unique($passwords)) !== count($usuarios)) {
        throw new RuntimeException('Las contrasenas deben ser diferentes.');
    }

    $conn = new mysqli('localhost', 'root', '', 'tallermoreno');
    $conn->set_charset('utf8mb4');
    $conn->begin_transaction();

    $stmt = $conn->prepare(
        "UPDATE personal SET password = ? WHERE email = ?"
    );

    foreach ($usuarios as $email) {
        $hash = password_hash($passwords[$email], PASSWORD_ARGON2ID);

        if (!password_verify($passwords[$email], $hash)) {
            throw new RuntimeException('Error al verificar el hash.');
        }

        $stmt->bind_param("ss", $hash, $email);
        $stmt->execute();

        if ($stmt->affected_rows !== 1) {
            throw new RuntimeException('Error al actualizar el usuario.');
        }
    }

    $conn->commit();
    $stmt->close();
    $conn->close();

    echo "Migracion completada correctamente.\n";
    echo "Usuarios actualizados: 2\n";
    echo "Algoritmo utilizado: Argon2id\n";

} catch (Throwable $e) {
    if (isset($conn)) {
        $conn->rollback();
    }

    fwrite(STDERR, "Error: no se pudo completar la migracion.\n");
    exit(1);
}