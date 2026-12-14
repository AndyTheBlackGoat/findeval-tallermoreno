# Informe de auditoría – Taller Moreno

**Alumno:** Andrés Salinas Rodas · **Asignatura:** Puesta en Producción Segura (5023)

## 1. Alcance

Se revisó el código PHP y SQL original (`c8d8762`) y las correcciones del fork (`0c16d7e`). Se encontraron 17 problemas de seguridad y un hallazgo informativo. La gravedad se ha estimado según el impacto y las condiciones de acceso.

No se ejecutaron exploits sobre la versión original ni se realizó un reescaneo exhaustivo. La posible explotación se explica a partir del código; las comprobaciones se hicieron sobre la aplicación corregida. Los fallos de sesión originales del panel y de la subida también limitaban las pruebas sobre la versión inicial. Las capturas enlazadas corresponden a comprobaciones o cambios realizados durante la práctica.

## 2. Hallazgos

### 01. Credenciales de MySQL en el código (Alta)
- **Archivo y líneas del original:** `config.php, línea 5`.
- **Problema y posible explotación:** Las credenciales estaban escritas en el código y se utilizaban para conectar con MySQL. Cualquiera con acceso al repositorio podía conocerlas.
- **Corrección:** Se trasladaron a un archivo privado fuera de la web, con permisos 640, y se cambiaron las contraseñas y los permisos de MySQL.
- **Comprobación:** Se comprobó la conexión de PHP y que el servicio podía leer la configuración, pero no modificarla. Los valores antiguos siguen en el historial y no se reutilizan.
- **Commit:** `563bf07`. **Evidencias:** [Permisos Configuracion Privada](evidencias/Permisos_Configuracion_Privada.png); [Configuracion Privada](evidencias/Configuracion_Privada.png); [MySQL Privilegios](evidencias/MySQL_Privilegios.png).

### 02. Secreto fijo de la aplicación (Informativa)
- **Archivo y líneas del original:** `config.php, línea 7`.
- **Problema y posible explotación:** La variable APP_SECRET tenía un valor fijo en el repositorio. No se encontró ninguna función que utilizase esta variable, por lo que no se ha demostrado una vulnerabilidad explotable.
- **Corrección:** Se retiró el valor del código y se generó uno nuevo fuera del directorio web.
- **Comprobación:** Se comprobó que la configuración funcionaba y que el nuevo secreto tenía la longitud prevista.
- **Commit:** `563bf07`. **Evidencias:** [Configuracion Privada](evidencias/Configuracion_Privada.png).

### 03. Errores de PHP visibles (Media)
- **Archivo y líneas del original:** `db.php, línea 11`.
- **Problema y posible explotación:** Los errores de ejecución podían aparecer en las respuestas web y mostrar información interna del servidor.
- **Corrección:** Se desactivaron los errores visibles, se mantuvo su registro y se añadió un mensaje genérico si falla la conexión.
- **Comprobación:** Se comprobaron los parámetros de PHP y la conexión. No se simuló la caída de MySQL.
- **Commit:** `563bf07`. **Evidencias:** [PHP Errores](evidencias/PHP_Errores.png); [PHP Configuracion](evidencias/PHP_Configuracion.png).

### 04. Contraseñas almacenadas con MD5 (Alta)
- **Archivo y líneas del original:** `login.php, línea 13; setup.sql`.
- **Problema y posible explotación:** La contraseña introducida se comparaba mediante MD5 con el valor de la base de datos. Este método protege mal las contraseñas si alguien consigue sus hashes.
- **Corrección:** Se sustituyó MD5 por Argon2id y password_verify, ampliando la columna de contraseñas a 255 caracteres.
- **Comprobación:** Se verificó el algoritmo de los dos usuarios y que podían iniciar sesión. No se intentó recuperar contraseñas.
- **Commit:** `f12f481`. **Evidencias:** [Passwords Argon2id](evidencias/Passwords_Argon2id.png); [Passwords Renovacion](evidencias/Passwords_Renovacion.png); [Panel Antonio](evidencias/Panel_Antonio.png); [Panel Sonia](evidencias/Panel_Sonia.png).

### 05. Contraseñas débiles y conocidas (Alta)
- **Archivo y líneas del original:** `setup.sql, líneas 32–33; README.md`.
- **Problema y posible explotación:** El proyecto original incluía contraseñas de demostración conocidas que podían facilitar accesos no autorizados.
- **Corrección:** Se bloquearon los usuarios iniciales hasta establecer nuevas contraseñas mediante una herramienta de consola.
- **Comprobación:** La contraseña antigua del jefe fue rechazada y ambos usuarios accedieron con las nuevas. No se comprobó por separado la antigua del segundo usuario.
- **Commit:** `f12f481, 0c16d7e`. **Evidencias:** [Login Rechazado](evidencias/Login_Rechazado.png); [Panel Antonio](evidencias/Panel_Antonio.png); [Panel Sonia](evidencias/Panel_Sonia.png).

### 06. Inyección SQL en el inicio de sesión (Alta)
- **Archivo y líneas del original:** `login.php, líneas 12–15`.
- **Problema y posible explotación:** Los datos del formulario se incorporaban directamente a la consulta SQL. Esto podía permitir alterar la autenticación.
- **Corrección:** Se usaron consultas preparadas y se añadió validación del correo y de la longitud de los campos.
- **Comprobación:** Se comprobó el acceso correcto e incorrecto y se registró el rechazo de un correo no válido. No se probaron todas las variantes de SQLi.
- **Commit:** `1bc7117, f12f481`. **Evidencias:** [Login Codigo Corregido](evidencias/Login_Codigo_Corregido.png); [Login Rechazado](evidencias/Login_Rechazado.png); [Panel Antonio](evidencias/Panel_Antonio.png).

### 07. Fijación de sesión (Alta)
- **Archivo y líneas del original:** `login.php, líneas 5–8 y 16–20`.
- **Problema y posible explotación:** El identificador recibido por GET se utilizaba para la sesión y no se renovaba al iniciar sesión. Podía facilitar la reutilización de una sesión conocida.
- **Corrección:** Se eliminó el parámetro sid, se restringieron las sesiones a cookies y se regeneró el identificador al autenticarse.
- **Comprobación:** Se revisaron el código y la configuración. Durante la práctica se comprobó el cambio de identificador y que sid se ignoraba; no se adjuntan las cookies.
- **Commit:** `1bc7117`. **Evidencias:** [Login Codigo Corregido](evidencias/Login_Codigo_Corregido.png); [PHP Configuracion](evidencias/PHP_Configuracion.png).

### 08. Inyección SQL en el panel (Alta)
- **Archivo y líneas del original:** `panel.php, líneas 12–22`.
- **Problema y posible explotación:** Los datos de las citas y notas se añadían directamente a las consultas UPDATE. Podían producir cambios no autorizados en la base de datos.
- **Corrección:** Se utilizaron consultas preparadas y se validaron los datos de entrada.
- **Comprobación:** Las actualizaciones válidas funcionaron y una entrada no válida fue rechazada con un error 400, sin alterar los datos.
- **Commit:** `8705b62`. **Evidencias:** [Panel Consultas Preparadas](evidencias/Panel_Consultas_Preparadas.png); [Panel Entrada Invalida](evidencias/Panel_Entrada_Invalida.png); [Panel Datos Restaurados](evidencias/Panel_Datos_Restaurados.png).

### 09. XSS almacenado (Alta)
- **Archivo y líneas del original:** `panel.php, líneas 33–44`.
- **Problema y posible explotación:** Las observaciones guardadas en MySQL se mostraban en el HTML sin convertir los caracteres especiales. El navegador podía interpretar contenido no deseado.
- **Corrección:** Se aplicó htmlspecialchars al mostrar los datos.
- **Comprobación:** Se introdujo una etiqueta HTML de prueba y se mostró como texto, sin interpretarla. No se ejecutó JavaScript contra usuarios.
- **Commit:** `8705b62`. **Evidencias:** [Panel Escape HTML](evidencias/Panel_Escape_HTML.png); [Panel Prueba XSS](evidencias/Panel_Prueba_XSS.png).

### 10. CSRF en la modificación de citas (Media)
- **Archivo y líneas del original:** `panel.php, líneas 12–22`.
- **Problema y posible explotación:** Los formularios podían actualizar citas sin comprobar un token de la sesión. Esto podía permitir cambios que el usuario no había solicitado.
- **Corrección:** Se añadió un token asociado a la sesión y se verifica antes de modificar los datos.
- **Comprobación:** Una solicitud con token incorrecto recibió un 403; se revisó que los datos no habían cambiado.
- **Commit:** `8705b62`. **Evidencias:** [Panel Token CSRF](evidencias/Panel_Token_CSRF.png); [Panel Rechazo CSRF](evidencias/Panel_Rechazo_CSRF.png); [Panel Datos Restaurados](evidencias/Panel_Datos_Restaurados.png).

### 11. Validación insuficiente de entradas (Media)
- **Archivo y líneas del original:** `panel.php, líneas 12–22`.
- **Problema y posible explotación:** Los valores del formulario llegaban a la base de datos sin suficientes restricciones, lo que podía producir datos incoherentes.
- **Corrección:** Se exigieron identificadores positivos, estados válidos y notas de hasta 2000 caracteres.
- **Comprobación:** Se comprobaron las operaciones normales y el rechazo de un identificador incorrecto. No se probaron todos los límites.
- **Commit:** `8705b62`. **Evidencias:** [Panel Consultas Preparadas](evidencias/Panel_Consultas_Preparadas.png); [Panel Entrada Invalida](evidencias/Panel_Entrada_Invalida.png).

### 12. Exposición de información de PHP (Media)
- **Archivo y líneas del original:** `info.php, línea 3`.
- **Problema y posible explotación:** La página utilizaba phpinfo y podía mostrar información detallada del entorno sin comprobar la sesión.
- **Corrección:** Se sustituyó por un mensaje de estado sencillo y se añadió una comprobación de sesión.
- **Comprobación:** Con sesión se mostró el mensaje previsto; sin sesión se redirigió al inicio de sesión.
- **Commit:** `2fff3a2`. **Evidencias:** [Info Codigo Corregido](evidencias/Info_Codigo_Corregido.png); [Info Respuesta](evidencias/Info_Respuesta.png); [Info Registros](evidencias/Info_Registros.png).

### 13. Lectura de archivos fuera del directorio (Alta)
- **Archivo y líneas del original:** `presupuesto.php, línea 6`.
- **Problema y posible explotación:** El nombre recibido por GET se utilizaba para leer el archivo. Podía permitir acceder a archivos fuera de la carpeta de presupuestos, según los permisos de PHP.
- **Corrección:** Se validaron el nombre, la extensión y la ubicación del archivo.
- **Comprobación:** Un presupuesto válido se mostró correctamente y una ruta no permitida fue rechazada con un 400.
- **Commit:** `f6f2d94`. **Evidencias:** [Presupuesto Codigo Corregido](evidencias/Presupuesto_Codigo_Corregido.png); [Presupuesto Valido](evidencias/Presupuesto_Valido.png); [Presupuesto Registros](evidencias/Presupuesto_Registros.png).

### 14. Descarga de presupuestos sin autenticación (Alta)
- **Archivo y líneas del original:** `presupuesto.php, línea 6`.
- **Problema y posible explotación:** La petición podía llegar a la lectura del presupuesto sin comprobar la sesión, exponiendo datos de clientes.
- **Corrección:** Se añadió el control de sesión y se bloqueó el acceso directo a la carpeta desde Apache.
- **Comprobación:** Se comprobó el 401 sin autenticación Apache y la redirección al login sin sesión PHP. No hay permisos individuales por presupuesto.
- **Commit:** `f6f2d94`. **Evidencias:** [Presupuesto Registros](evidencias/Presupuesto_Registros.png); [HTTP Sin Autenticacion](evidencias/HTTP_Sin_Autenticacion.png); [HTTP Con Basic Auth](evidencias/HTTP_Con_Basic_Auth.png).

### 15. Subida de archivos sin validación (Alta)
- **Archivo y líneas del original:** `subir.php, líneas 11–14`.
- **Problema y posible explotación:** Los archivos recibidos se guardaban sin comprobar suficientemente su contenido. Podían almacenarse archivos no permitidos; su ejecución dependería de la configuración del servidor.
- **Corrección:** Se restringieron formato, extensión, tipo y tamaño a 5 MiB. Apache impide el acceso directo y la ejecución PHP en uploads.
- **Comprobación:** Se aceptó una fotografía JPEG y se registraron rechazos de archivos inválidos y peticiones demasiado grandes. No se probaron todos los formatos ni se recodifican imágenes.
- **Commit:** `cd12e17`. **Evidencias:** [Subida Codigo Corregido](evidencias/Subida_Codigo_Corregido.png); [Subida Permisos](evidencias/Subida_Permisos.png); [Subida Foto Valida](evidencias/Subida_Foto_Valida.png); [Subida Registros](evidencias/Subida_Registros.png); [Apache Limite 413](evidencias/Apache_Limite_413.png).

### 16. Sobrescritura de archivos (Media)
- **Archivo y líneas del original:** `subir.php, líneas 12–13`.
- **Problema y posible explotación:** El nombre enviado por el usuario se utilizaba para guardar el archivo. Dos archivos con el mismo nombre podían sobrescribirse.
- **Corrección:** Se generan nombres aleatorios y se comprueba que no existan.
- **Comprobación:** Al subir la misma imagen varias veces se crearon archivos con nombres distintos y contenido idéntico.
- **Commit:** `cd12e17`. **Evidencias:** [Subida Codigo Corregido](evidencias/Subida_Codigo_Corregido.png); [Subida Nombres Distintos](evidencias/Subida_Nombres_Distintos.png).

### 17. CSRF en la subida de archivos (Media)
- **Archivo y líneas del original:** `subir.php, líneas 11–13`.
- **Problema y posible explotación:** La operación de subida no comprobaba un token de sesión, por lo que podía realizarse una operación no solicitada bajo ciertas condiciones.
- **Corrección:** Se añadió el token y su comprobación antes de guardar el archivo.
- **Comprobación:** Se registró el rechazo con un 403. No se demostró que una web externa pudiera seleccionar archivos locales.
- **Commit:** `cd12e17`. **Evidencias:** [Subida Codigo Corregido](evidencias/Subida_Codigo_Corregido.png); [Subida Registros](evidencias/Subida_Registros.png).

### 18. CSRF en el cierre de sesión (Baja)
- **Archivo y líneas del original:** `salir.php, línea 3`.
- **Problema y posible explotación:** El cierre de sesión aceptaba peticiones sin comprobar el método ni el token, por lo que podía cerrar una sesión sin que el usuario lo quisiera.
- **Corrección:** Se exigió POST con token válido y se añadieron la eliminación de la cookie y el cierre de sesión.
- **Comprobación:** Se rechazaron peticiones GET y POST no válidas; el cierre correcto devolvió al login. No se revisaron por separado todos los atributos de la cookie eliminada.
- **Commit:** `0cf43f4`. **Evidencias:** [Salida Codigo Corregido](evidencias/Salida_Codigo_Corregido.png); [Salida GET Rechazada](evidencias/Salida_GET_Rechazada.png); [Salida Registros](evidencias/Salida_Registros.png).

## 3. Otras correcciones

- Se añadió session_start al panel y a la subida de fotos para recuperar la sesión correctamente. Commits `7a5c8c0` y `cd12e17`. Evidencias: [Panel Antonio](evidencias/Panel_Antonio.png); [Subida Foto Valida](evidencias/Subida_Foto_Valida.png).
- Se creó la carpeta uploads con permisos 750 y los archivos con 640. Evidencias: [Permisos Despliegue](evidencias/Permisos_Despliegue.png); [Subida Nombres Distintos](evidencias/Subida_Nombres_Distintos.png).

## 4. Resultados y limitaciones

En la VM se superaron 47 pruebas automatizadas (26 de PHPUnit y 21 de HTTP/HTTPS) y 10 comprobaciones de conectividad. Evidencias: [Testing Resultados](evidencias/Testing_Resultados.png); [Red Pruebas Puertos](evidencias/Red_Pruebas_Puertos.png). Las pruebas no cubren todos los casos del navegador, carga, concurrencia ni todo el código.

La aplicación funciona en una única VM y no existe servidor público separado. PHP necesita acceder a MySQL, por lo que no hay aislamiento completo si se compromete el proceso PHP. Para mejorar el despliegue se podrían separar servicios, limitar permisos por recurso, validar las imágenes de forma más completa y conservar copias de seguridad fuera del equipo.

## 5. Repositorio

- Original: https://github.com/andriufit/findeval-tallermoreno
- Fork y pruebas: https://github.com/AndyTheBlackGoat/findeval-tallermoreno
