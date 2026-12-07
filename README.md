# Escucha Vecinal
Aplicación Laravel para recibir inquietudes ciudadanas y preparar informes con revisión humana. El formulario público está en /participar y el panel en /equipo.

## Instalación local
Con PHP 8.3+, Composer, MySQL y la extensión pdo_mysql, crea una base vacía y configura su conexión en .env. En una instalación nueva, copia .env.example a .env, ejecuta `composer install` y genera la clave una sola vez con `php artisan key:generate`. Conserva la clave existente en instalaciones que ya tengan contactos cifrados.

```sh
php artisan migrate
php artisan escucha:admin equipo@ejemplo.org
php artisan serve
```

El comando de administrador solicita el nombre y la contraseña en la terminal. Una vez dentro, Administración permite crear usuarios y combinar roles. Los contactos se muestran solo a administradores. En otra terminal del proyecto deja en ejecución `php artisan queue:work --timeout=75 --tries=1` para procesar las inquietudes. La web se abre en http://127.0.0.1:8000. Ejecuta `php artisan test` para probar el flujo con SQLite en memoria.

## Fuentes y análisis
El equipo incorpora fuentes y su resumen en el panel. El análisis utiliza los resúmenes registrados y conserva una copia de las referencias utilizadas en cada versión. El archivo original queda en almacenamiento privado. LISTENING_FILES_PATH permite elegir una ruta absoluta para archivos locales. Las integraciones automáticas con repositorios y el mapa interactivo quedan para una fase posterior.

Para habilitar IA configura LISTENING_AI_ENDPOINT con la URL completa del servicio compatible con chat completions, LISTENING_AI_MODEL y, si procede, LISTENING_AI_KEY. Reinicia el trabajador después de cambiar la configuración. Sin proveedor se crea un borrador local identificado como tal a partir del relato y coincidencias léxicas. El error de un proveedor se registra en el expediente y se puede reintentar desde el panel. Los campos de contacto se guardan por separado y cifrados. La consulta de IA usa una selección de respuestas y elimina patrones de teléfono y correo del texto libre. Revisar los relatos y condiciones del proveedor antes de habilitar el servicio externo.

## Revisión y entrega
El analista edita y envía el informe a revisión. El revisor puede solicitar correcciones o aprobar una versión. El equipo puede descargar la versión aprobada en PDF. El analista registra la fecha, medio y destinatario de entrega, añade seguimiento y cierra el expediente.

## Copias y recuperación
Detén temporalmente los envíos y el trabajador. Exporta MySQL con `mysqldump --single-transaction -u USUARIO -p --result-file=respaldo.sql BASE`. Copia la carpeta privada de archivos y conserva .env y APP_KEY en un respaldo protegido separado. Restaura el SQL en una base vacía mediante el cliente MySQL (`source ruta/respaldo.sql`), restaura la carpeta privada, configura .env, ejecuta las migraciones pendientes y verifica un expediente y su archivo antes de reiniciar el trabajador.

## Decisiones del piloto
El catálogo inicial cubre las nueve provincias de Junín. Proviene de [ubigeos-peru-data](https://github.com/RitchieRD/ubigeos-peru-data) e incluye [Sangani](https://busquedas.elperuano.pe/api/visor_html/2535522-1). El equipo debe validar el alcance. Una respuesta negativa conserva únicamente la decisión anónima, el texto, su versión y la fecha. Antes de abrir al público hay que confirmar esta política, el aviso completo, el acceso a contactos, las fuentes, el proveedor y presupuesto de IA, los medios y destinatarios de entrega y el alojamiento. El piloto local no envía informes por correo ni WhatsApp.
