<?php
// Pruebas de integracion con PHPUnit - Taller Moreno S.L.
// Ejecutar en Ubuntu con el usuario www-data.

use PHPUnit\Framework\TestCase;

final class DatabaseTest extends TestCase
{
    private static $conexion;

    public static function setUpBeforeClass(): void
    {
        require_once '/var/www/tallermoreno/db.php';
        if (hash_file('sha256', __DIR__ . '/../../tarifas.php') !==
            hash_file('sha256', '/var/www/tallermoreno/tarifas.php')) {
            throw new RuntimeException('Las versiones de tarifas.php no coinciden.');
        }

        require_once __DIR__ . '/../../tarifas.php';

        self::$conexion = $conn;
    }

    public static function tearDownAfterClass(): void
    {
        if (self::$conexion instanceof mysqli) {
            self::$conexion->close();
        }
    }

    public function testConexionMySQL(): void
    {
        $this->assertInstanceOf(mysqli::class, self::$conexion);
    }

    public function testUsuarioBaseDatos(): void
    {
        $usuario = self::$conexion
            ->query("SELECT CURRENT_USER()")
            ->fetch_row()[0];

        $this->assertSame('tallermoreno@localhost', $usuario);
    }

    public function testCodificacion(): void
    {
        $this->assertSame(
            'utf8mb4',
            self::$conexion->character_set_name()
        );
    }

    /**
     * @dataProvider proveedorTablas
     */
    public function testConsultaTablas($tabla, $esperado): void
    {
        $total = self::$conexion
            ->query("SELECT COUNT(*) FROM $tabla")
            ->fetch_row()[0];

        $this->assertSame($esperado, (int)$total);
    }

    public static function proveedorTablas(): array
    {
        return [
            'IT04 - Personal' => ['personal', 2],
            'IT05 - Clientes' => ['clientes', 3],
            'IT06 - Citas' => ['citas', 3]
        ];
    }

    /**
     * @dataProvider proveedorUsuarios
     */
    public function testHashArgon2id($email): void
    {
        $stmt = self::$conexion->prepare(
            "SELECT password FROM personal WHERE email = ?"
        );

        $stmt->bind_param('s', $email);
        $stmt->execute();

        $fila = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        $this->assertNotNull($fila);

        $info = password_get_info($fila['password']);

        $this->assertSame('argon2id', $info['algoName']);
    }

    public static function proveedorUsuarios(): array
    {
        return [
            'IT07 - Antonio Moreno' => ['jefe@tallermoreno.es'],
            'IT08 - Sonia Gil' => ['mecanico@tallermoreno.es']
        ];
    }

    /**
     * @dataProvider proveedorCitas
     */
    public function testIntegracionTarifas($id, $esperado): void
    {
        $stmt = self::$conexion->prepare(
            "SELECT tipo FROM citas WHERE id = ?"
        );

        $stmt->bind_param('i', $id);
        $stmt->execute();

        $cita = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        $this->assertNotNull($cita);

        $this->assertEqualsWithDelta(
            $esperado,
            calcular_precio($cita['tipo'], 60),
            0.00001
        );
    }

    public static function proveedorCitas(): array
    {
        return [
            'IT09 - Cita 1' => [1, 118.00],
            'IT10 - Cita 2' => [2, 73.00],
            'IT11 - Cita 3' => [3, 63.00]
        ];
    }
}
