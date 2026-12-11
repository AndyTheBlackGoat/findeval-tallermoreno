<?php
// Pruebas unitarias con PHPUnit - Taller Moreno S.L.

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../../tarifas.php';

final class TarifasTest extends TestCase
{
    /**
     * @dataProvider proveedorTarifas
     */
    public function testTarifaBase($tipo, $esperado): void
    {
        $this->assertEqualsWithDelta(
            $esperado,
            tarifa_por_tipo($tipo),
            0.00001
        );
    }

    public static function proveedorTarifas(): array
    {
        return [
            'UT01 - Revision' => ['revision', 45.00],
            'UT02 - Frenos' => ['frenos', 90.00],
            'UT03 - Emision' => ['emision', 35.00],
            'UT04 - Diagnostico' => ['diagnostico', 55.00],
            'UT05 - Desconocido' => ['desconocido', 0.00]
        ];
    }

    /**
     * @dataProvider proveedorPrecios
     */
    public function testCalculoPrecio($tipo, $minutos, $fidelidad, $esperado): void
    {
        $this->assertEqualsWithDelta(
            $esperado,
            calcular_precio($tipo, $minutos, $fidelidad),
            0.00001
        );
    }

    public static function proveedorPrecios(): array
    {
        return [
            'UT06 - Revision 60 minutos' => ['revision', 60, 0, 73.00],
            'UT07 - Frenos 30 minutos' => ['frenos', 30, 0, 104.00],
            'UT08 - Emision sin mano de obra' => ['emision', 0, 0, 35.00],
            'UT09 - Minutos negativos' => ['revision', -30, 0, 45.00],
            'UT10 - Fidelidad 2 anios' => ['revision', 60, 2, 73.00],
            'UT11 - Fidelidad 3 anios' => ['revision', 60, 3, 65.70],
            'UT12 - Fidelidad 5 anios' => ['revision', 60, 5, 65.70],
            'UT13 - Redondeo 1 minuto' => ['revision', 1, 0, 45.47],
            'UT14 - Desconocido sin mano de obra' => ['desconocido', 0, 0, 0.00],
            'UT15 - Desconocido con mano de obra' => ['desconocido', 60, 0, 28.00]
        ];
    }
}
