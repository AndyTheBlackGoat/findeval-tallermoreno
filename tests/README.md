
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

## Suite de pruebas con PHPUnit

Se incorpora PHPUnit 9.6.17 como framework de testing
para acreditar el requisito 11 de la evaluacion.

### Instalacion en Ubuntu Server 24.04

    sudo apt install -y --no-install-recommends phpunit

PHPUnit se utiliza exclusivamente desde la consola.
Los archivos de testing no se publican en Apache.

### Pruebas unitarias

Archivo: tests/Unit/TarifasTest.php

    cd /opt/tallermoreno
    phpunit --configuration phpunit.xml --testsuite Unit

Cobertura funcional:
- 5 casos de tarifas base.
- 4 casos de calculo de precios.
- 3 casos de descuentos por fidelidad.
- 3 casos de redondeo y valores limite.

Total: 15 pruebas unitarias.

### Pruebas de integracion

Archivo: tests/Integration/DatabaseTest.php

    cd /opt/tallermoreno
    sudo -u www-data phpunit --configuration phpunit.xml --testsuite Integration

Cobertura funcional:
- Conexion PHP con MySQL.
- Identidad del usuario de base de datos.
- Codificacion utf8mb4.
- Consultas de personal, clientes y citas.
- Verificacion del algoritmo Argon2id.
- Integracion de citas y calculo de tarifas.

Total: 11 pruebas de integracion.

### Ejecucion completa de PHPUnit

    cd /opt/tallermoreno
    sudo -u www-data phpunit --configuration phpunit.xml --testdox

Total previsto: 26 pruebas.

### Pruebas complementarias HTTP y HTTPS

    sudo bash tests/test_integracion_http.sh

Total: 21 pruebas de infraestructura y control de acceso.

### Limitaciones de la suite

- Las pruebas de integracion dependen de los datos de
  demostracion instalados en MySQL.
- Las consultas de integracion son de solo lectura.
- No se realizan pruebas de carga ni concurrencia.
- No se mide el porcentaje de cobertura de codigo.
- No se automatizan todas las interacciones del navegador.
- La auditoria de seguridad se complementa con pruebas
  manuales y evidencias independientes.
- La adaptacion a PHPUnit no representa nuevos casos
  funcionales respecto a las pruebas originales.

Se conservan los scripts originales para facilitar la
ejecucion independiente y las comprobaciones durante
la defensa presencial.
