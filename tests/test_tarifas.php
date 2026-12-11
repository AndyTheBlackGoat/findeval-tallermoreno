
<?php
// Pruebas unitarias - Taller Moreno S.L.
// Verificacion automatizada de las reglas de tarifas.

require_once __DIR__ . '/../tarifas.php';

$correctas = 0;
$fallidas = 0;

function comprobar($id, $descripcion, $esperado, $obtenido) {
    global $correctas, $fallidas;

    if (abs($esperado - $obtenido) < 0.00001) {
        echo "[OK] $id - $descripcion";
        $correctas++;
    } else {
        echo "[ERROR] $id - $descripcion";
        $fallidas++;
    }

    echo " | Esperado: " . number_format($esperado, 2, '.', '');
    echo " | Obtenido: " . number_format($obtenido, 2, '.', '');
    echo PHP_EOL;
}

echo "============================================" . PHP_EOL;
echo " PRUEBAS UNITARIAS - TALLER MORENO S.L." . PHP_EOL;
echo "============================================" . PHP_EOL;

echo PHP_EOL . "=== TARIFAS BASE ===" . PHP_EOL;

comprobar('UT01', 'Tarifa revision', 45.00, tarifa_por_tipo('revision'));
comprobar('UT02', 'Tarifa frenos', 90.00, tarifa_por_tipo('frenos'));
comprobar('UT03', 'Tarifa emision', 35.00, tarifa_por_tipo('emision'));
comprobar('UT04', 'Tarifa diagnostico', 55.00, tarifa_por_tipo('diagnostico'));
comprobar('UT05', 'Tipo desconocido', 0.00, tarifa_por_tipo('desconocido'));

echo PHP_EOL . "=== CALCULO DE PRECIOS ===" . PHP_EOL;

comprobar('UT06', 'Revision con 60 minutos', 73.00, calcular_precio('revision', 60));
comprobar('UT07', 'Frenos con 30 minutos', 104.00, calcular_precio('frenos', 30));
comprobar('UT08', 'Emision sin mano de obra', 35.00, calcular_precio('emision', 0));
comprobar('UT09', 'Minutos negativos', 45.00, calcular_precio('revision', -30));

echo PHP_EOL . "=== DESCUENTOS POR FIDELIDAD ===" . PHP_EOL;

comprobar('UT10', 'Fidelidad de 2 anios', 73.00, calcular_precio('revision', 60, 2));
comprobar('UT11', 'Fidelidad de 3 anios', 65.70, calcular_precio('revision', 60, 3));
comprobar('UT12', 'Fidelidad de 5 anios', 65.70, calcular_precio('revision', 60, 5));

echo PHP_EOL . "=== REDONDEO Y CASOS LIMITE ===" . PHP_EOL;

comprobar('UT13', 'Redondeo con 1 minuto', 45.47, calcular_precio('revision', 1));
comprobar('UT14', 'Tipo desconocido sin mano de obra', 0.00, calcular_precio('desconocido', 0));
comprobar('UT15', 'Tipo desconocido con mano de obra', 28.00, calcular_precio('desconocido', 60));

echo PHP_EOL . "============================================" . PHP_EOL;
echo "Total de pruebas: " . ($correctas + $fallidas) . PHP_EOL;
echo "Correctas: $correctas" . PHP_EOL;
echo "Fallidas: $fallidas" . PHP_EOL;
echo "Resultado: " . ($fallidas === 0 ? 'SATISFACTORIO' : 'FALLIDO') . PHP_EOL;
echo "============================================" . PHP_EOL;

exit($fallidas === 0 ? 0 : 1);
