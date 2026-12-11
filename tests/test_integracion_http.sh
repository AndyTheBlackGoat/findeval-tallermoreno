
#!/usr/bin/env bash

# Pruebas de integracion HTTP y HTTPS - Taller Moreno S.L.
# Ejecutar desde Ubuntu con sudo.

BASE_URL="https://127.0.0.1"
CA="/etc/tallermoreno/ca/ca.crt"

correctas=0
fallidas=0

if [ "$EUID" -ne 0 ]; then
    echo "Ejecutar este script con sudo."
    exit 1
fi

comprobar_http() {
    local ruta="$1"
    local esperado="$2"
    local autenticado="$3"
    local obtenido
    local resultado

    if [ "$autenticado" = "si" ]; then
        obtenido=$(printf 'user = "admin-taller:%s"\n' "$PASS_APACHE" |
            curl --config - --cacert "$CA" \
            --connect-timeout 5 --max-time 10 \
            -sS -o /dev/null -w '%{http_code}' \
            "$BASE_URL$ruta")
    else
        obtenido=$(curl --cacert "$CA" \
            --connect-timeout 5 --max-time 10 \
            -sS -o /dev/null -w '%{http_code}' \
            "$BASE_URL$ruta")
    fi

    if [ "$obtenido" = "$esperado" ]; then
        resultado="[OK]"
        correctas=$((correctas + 1))
    else
        resultado="[ERROR]"
        fallidas=$((fallidas + 1))
    fi

    printf "%-25s %-12s %-12s %s\n" \
        "$ruta" "$esperado" "$obtenido" "$resultado"
}

echo "============================================"
echo " PRUEBAS DE INTEGRACION - TALLER MORENO S.L."
echo "============================================"

echo
echo "=== CONTROL DE ACCESO SIN AUTENTICACION ==="

printf "%-25s %-12s %-12s %s\n" \
    "RUTA" "ESPERADO" "OBTENIDO" "RESULTADO"

comprobar_http "/" 401 no
comprobar_http "/login.php" 401 no
comprobar_http "/panel.php" 401 no
comprobar_http "/presupuesto.php" 401 no
comprobar_http "/subir.php" 401 no
comprobar_http "/salir.php" 401 no
comprobar_http "/info.php" 401 no
comprobar_http "/config.php" 403 no
comprobar_http "/db.php" 403 no
comprobar_http "/uploads/" 403 no
comprobar_http "/presupuestos/" 403 no

echo
read -rs -p "Contrasena de autenticacion Apache: " PASS_APACHE
echo

echo
echo "=== AUTENTICACION APACHE SIN SESION PHP ==="

printf "%-25s %-12s %-12s %s\n" \
    "RUTA" "ESPERADO" "OBTENIDO" "RESULTADO"

comprobar_http "/login.php" 200 si
comprobar_http "/panel.php" 302 si
comprobar_http "/presupuesto.php" 302 si
comprobar_http "/subir.php" 302 si
comprobar_http "/info.php" 302 si
comprobar_http "/salir.php" 403 si
comprobar_http "/config.php" 403 si
comprobar_http "/db.php" 403 si
comprobar_http "/uploads/" 403 si
comprobar_http "/presupuestos/" 403 si

unset PASS_APACHE

echo
echo "============================================"
echo "Total de pruebas: $((correctas + fallidas))"
echo "Correctas: $correctas"
echo "Fallidas: $fallidas"

if [ "$fallidas" -eq 0 ]; then
    echo "Resultado: SATISFACTORIO"
    echo "============================================"
    exit 0
else
    echo "Resultado: FALLIDO"
    echo "============================================"
    exit 1
fi
