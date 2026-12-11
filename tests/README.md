
# Pruebas automatizadas - Taller Moreno S.L.

## Objetivo

Verificar el funcionamiento de la aplicacion y los controles
de seguridad implantados durante el bastionado de la infraestructura.

## Pruebas disponibles

| Archivo | Tipo | Numero de pruebas |
|---|---|---:|
| test_tarifas.php | Unitarias | 15 |
| test_integracion_mysql.php | Integracion PHP y MySQL | 11 |
| test_integracion_http.sh | Integracion HTTP y HTTPS | 21 |
| Total | | 47 |

## Pruebas unitarias

Comprueban las tarifas base, el calculo de precios,
los descuentos por fidelidad, el redondeo y los casos limite.

### Ejecucion en Windows

```powershell
php .\tests\test_tarifas.php
```

### Ejecucion en Ubuntu

```bash
cd /opt/tallermoreno
php tests/test_tarifas.php
```

## Pruebas de integracion PHP y MySQL

Comprueban:

- Conexion con MySQL.
- Identidad del usuario de base de datos.
- Codificacion utf8mb4.
- Lectura de las tablas de la aplicacion.
- Almacenamiento de contrasenas mediante Argon2id.
- Integracion de citas y calculo de tarifas.

Requieren la aplicacion desplegada y los datos originales
de demostracion.

```bash
cd /opt/tallermoreno
sudo -u www-data php tests/test_integracion_mysql.php
```

## Pruebas de integracion HTTP y HTTPS

Comprueban:

- Autenticacion adicional de Apache.
- Restricciones de acceso a rutas sensibles.
- Proteccion de archivos de configuracion.
- Proteccion de presupuestos y fotografias.
- Redireccion al login cuando no existe una sesion PHP.
- Validacion del certificado HTTPS mediante la CA privada.

```bash
cd /opt/tallermoreno
sudo bash tests/test_integracion_http.sh
```

El script solicita la contrasena de autenticacion de Apache
durante la ejecucion. No almacena credenciales.

## Interpretacion de resultados

- [OK]: resultado obtenido igual al esperado.
- [ERROR]: resultado diferente al esperado.
- Codigo de salida 0: todas las pruebas superadas.
- Codigo de salida 1: una o varias pruebas fallidas.

## Consideraciones de seguridad

Los archivos de pruebas permanecen en el repositorio y no se
despliegan en el directorio web de Apache.

Las pruebas se realizan exclusivamente en el entorno de laboratorio
autorizado y no modifican los datos originales de la aplicacion.
