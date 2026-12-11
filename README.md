# Taller Moreno - Gestion de cita previa del taller mecanico

> Material de laboratorio para la practica de fin de evaluacion
> del Modulo 5023.
>
> Proyecto original con vulnerabilidades deliberadas, auditado,
> corregido y desplegado en un entorno controlado.
>
> Uso exclusivo en localhost y redes del laboratorio.

## 1. Informacion del proyecto

- Alumno: Andres Salinas Rodas.
- Modalidad: Individual.
- Opcion A: Taller Moreno.
- Arquitectura: Monolito PHP sobre una maquina virtual.
- Nota maxima de la opcion: 7 puntos.

Repositorio original:

https://github.com/andriufit/findeval-tallermoreno

Fork utilizado para el desarrollo:

https://github.com/AndyTheBlackGoat/findeval-tallermoreno

## 2. Descripcion de la aplicacion

Aplicacion interna de Taller Moreno S.L., taller mecanico
de Getafe.

Permite al personal del taller gestionar citas, modificar
estados, anadir observaciones, consultar presupuestos y
almacenar fotografias de los vehiculos.

La aplicacion conserva la arquitectura monolitica PHP
procedural del proyecto original, sin incorporar frameworks
de desarrollo ni servicios innecesarios.

## 3. Tecnologias utilizadas

| Componente | Tecnologia |
|---|---|
| Hipervisor | VMware Workstation Player 17.5 |
| Sistema operativo | Ubuntu Server 24.04.5 LTS |
| Servidor web | Apache 2.4.58 |
| Backend | PHP 8.3.6 |
| Base de datos | MySQL 8.0.46 |
| Firewall | UFW |
| Administracion remota | OpenSSH con ED25519 |
| Cifrado HTTPS | TLS 1.2 y TLS 1.3 |
| Certificados | Autoridad de certificacion privada |
| Testing | PHPUnit 9.6.17 |
| Control de versiones | Git y GitHub |

## 4. Arquitectura de infraestructura

Se utiliza una unica maquina virtual Ubuntu Server.

| Recurso | Configuracion |
|---|---|
| Nombre | srv-tallermoreno |
| CPU | 2 vCPU |
| RAM | 4 GB |
| Disco virtual | 20 GB |
| Red NAT | 192.168.98.0/24 |
| IP NAT | 192.168.98.10 |
| Red de gestion | 192.168.174.0/24 |
| IP de gestion | 192.168.174.10 |
| Equipo administrador | 192.168.174.1 |

La red NAT proporciona salida a Internet para mantenimiento
y actualizaciones.

La red Host-only permite administrar la infraestructura
desde el equipo Windows autorizado.

La aplicacion funciona sin conexion a Internet.

## 5. Politica de comunicaciones

| Origen | Destino | Puerto | Politica |
|---|---|---|---|
| Equipo administrador | Ubuntu | 22/TCP | Permitir |
| Equipo administrador | Apache HTTPS | 443/TCP | Permitir |
| PHP local | MySQL local | 3306/TCP | Permitir |
| Localhost | Apache HTTP | 80/TCP | Permitir |
| Localhost | Apache HTTPS | 443/TCP | Permitir |
| Red NAT | SSH y HTTPS | 22 y 443/TCP | Denegar |
| Redes externas | MySQL | 3306 y 33060/TCP | Denegar |
| Otros accesos entrantes | Servidor | Cualquiera | Denegar |

UFW aplica una politica de denegacion por defecto para
las conexiones entrantes.

El reenvio IPv4 e IPv6 permanece deshabilitado.

## 6. Seguridad de la infraestructura

### Sistema operativo y SSH

- Sistema actualizado.
- Acceso SSH mediante clave ED25519.
- Autenticacion SSH por contrasena deshabilitada.
- Acceso directo de root deshabilitado.
- Restriccion del usuario autorizado.
- Limite de intentos y tiempo de autenticacion.
- Firewall con politica restrictiva.

### Apache

- HTTPS mediante una CA privada.
- TLS 1.2 y TLS 1.3.
- Autenticacion adicional HTTP Basic mediante bcrypt.
- Acceso limitado al equipo de gestion y localhost.
- Indices de directorios deshabilitados.
- Metodo TRACE deshabilitado.
- Ocultacion de versiones detalladas.
- Cabeceras de seguridad.
- Limites de tiempo y conexiones persistentes.
- Proteccion frente a peticiones lentas.
- Limite de peticion HTTP de 8 MiB.
- Registros independientes de acceso y errores.
- Modulos y configuraciones innecesarios deshabilitados.

### PHP

- Credenciales y secretos fuera del directorio web.
- Errores internos no visibles para el usuario.
- Registro de errores habilitado.
- Cookies Secure, HttpOnly y SameSite Strict.
- Modo estricto de sesiones.
- Limite de subida de fotografias de 5 MiB.
- Validacion de archivos y nombres aleatorios.

### MySQL

- Escucha exclusiva en localhost.
- Usuario independiente para la aplicacion.
- Principio de minimo privilegio.
- Permisos restringidos por tablas y columnas.
- local_infile deshabilitado.
- Contrasenas de los usuarios almacenadas con Argon2id.

## 7. Superficie de la aplicacion

| Metodo | Ruta | Funcion |
|---|---|---|
| GET/POST | /login.php | Autenticacion de usuarios |
| GET | /panel.php | Consulta de citas |
| POST | /panel.php | Actualizacion de estados y observaciones |
| GET | /presupuesto.php?f= | Consulta de presupuestos autorizados |
| GET/POST | /subir.php | Subida segura de fotografias |
| GET | /info.php | Informacion limitada del servicio |
| POST | /salir.php | Cierre de sesion protegido contra CSRF |

El archivo tarifas.php contiene las funciones de negocio
utilizadas para calcular los precios.

Los archivos config.php y db.php no son accesibles
directamente mediante HTTP.

Los directorios uploads y presupuestos tienen restringido
el acceso web directo.

## 8. Auditoria y correcciones de seguridad

Durante la auditoria se identificaron y trataron 18 hallazgos
de seguridad, ademas de problemas funcionales.

Principales medidas:

- Externalizacion de credenciales y secretos.
- Eliminacion de contrasenas almacenadas mediante MD5.
- Migracion a Argon2id.
- Consultas SQL preparadas.
- Proteccion contra fijacion de sesion.
- Proteccion contra XSS.
- Tokens CSRF.
- Validacion de entradas.
- Prevencion de path traversal.
- Restricciones en la descarga de presupuestos.
- Validacion del formato y tamano de archivos.
- Eliminacion de la exposicion publica de phpinfo.
- Cierre seguro de sesiones.

Las correcciones estan registradas mediante commits
independientes en este fork.

## 9. Acceso a la aplicacion

Direccion de administracion:

    https://192.168.174.10/

El acceso requiere dos comprobaciones consecutivas:

1. Autenticacion adicional de Apache.
2. Autenticacion propia de Taller Moreno.

Usuarios de demostracion:

- jefe@tallermoreno.es
- mecanico@tallermoreno.es

Las contrasenas no se incluyen en el repositorio.

Los usuarios iniciales de setup.sql permanecen bloqueados
hasta que se establezcan sus contrasenas mediante
tools/gestionar_passwords.php.

## 10. Ubicaciones del despliegue

| Elemento | Ruta |
|---|---|
| Repositorio | /opt/tallermoreno |
| Aplicacion desplegada | /var/www/tallermoreno |
| Configuracion privada | /etc/tallermoreno |
| Configuracion Apache | /etc/apache2 |
| Configuracion PHP | /etc/php/8.3/apache2 |
| Registros Apache | /var/log/apache2 |
| Copias internas | /var/backups/tallermoreno |

El repositorio, las pruebas, setup.sql y las herramientas
administrativas no se publican en el directorio web.

La configuracion privada y las claves de seguridad deben
aprovisionarse localmente. No se distribuyen credenciales
activas ni claves privadas en GitHub.

## 11. Pruebas automatizadas

Se ha desarrollado una suite de 47 casos de prueba.

| Tipo | Casos | Herramienta |
|---|---:|---|
| Unitarias | 15 | PHPUnit |
| Integracion PHP y MySQL | 11 | PHPUnit |
| Integracion HTTP y HTTPS | 21 | Bash y curl |
| Total | 47 | |

Ejecutar PHPUnit desde Ubuntu:

    cd /opt/tallermoreno
    sudo -u www-data phpunit --configuration phpunit.xml

Ejecutar las pruebas HTTP:

    sudo bash tests/test_integracion_http.sh

Resultados verificados:

- PHPUnit: 26 pruebas y 31 aserciones satisfactorias.
- HTTP y HTTPS: 21 pruebas satisfactorias.
- Conectividad: 10 comprobaciones satisfactorias.

Se conservan los scripts de testing originales.

Consultar tests/README.md para conocer la cobertura
funcional, instrucciones y limitaciones.

## 12. Justificacion de la arquitectura

Se ha elegido la opcion A por su arquitectura sencilla,
sus requisitos de recursos reducidos y la posibilidad
de administrar y defender completamente el despliegue.

No se utiliza Docker porque la aplicacion requiere
unicamente Apache, PHP y MySQL en una VM.

La instalacion nativa permite gestionar directamente
systemd, UFW, los permisos del sistema y la configuracion
de cada servicio.

Taller Moreno es una aplicacion interna, por lo que
no se incorpora un servidor publico independiente.

No se publica ningun servicio deliberadamente en Internet.

## 13. Limitaciones

La arquitectura monolitica utiliza una unica maquina
virtual y constituye un punto unico de fallo.

La restriccion de MySQL a localhost evita su acceso
directo desde las redes externas, pero no garantiza
el aislamiento ante un compromiso completo del proceso
PHP autorizado para acceder a la base de datos.

Una separacion mas fuerte requeriria aislamiento adicional
de procesos, servicios o maquinas.

La suite automatizada no cubre todas las interacciones
del navegador, concurrencia, rendimiento ni la totalidad
del codigo fuente.

Las credenciales del entorno son exclusivamente de
laboratorio y no deben reutilizarse en produccion.

## 14. Recuperacion y defensa

Se dispone de una copia completa de la maquina virtual
realizada con el sistema apagado.

Comprobaciones realizadas:

- 23 archivos copiados y verificados mediante SHA-256.
- Arranque funcional desde la copia de recuperacion.
- Acceso SSH y HTTPS.
- Servicios principales activos.
- Integridad funcional de MySQL.
- Ejecucion satisfactoria de PHPUnit.
- Funcionamiento de la aplicacion sin Internet.

La copia contiene informacion privada y no se incluye
en el repositorio ni en los entregables oficiales.

## 15. Aviso final

Este proyecto se ha desarrollado exclusivamente para
la practica de fin de evaluacion del Modulo 5023.

No constituye una certificacion de seguridad ni debe
exponerse a Internet como servicio de produccion.
