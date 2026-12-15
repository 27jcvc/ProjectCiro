# ProjectCiro

Tienda de joyería en PHP y MariaDB. Incluye catálogo, cuenta de cliente, administración y API JSON. La interfaz está en catalán y castellano.

Demo: [Enllaç](https://projectciro-production-c5423edf.up.railway.app/)

## Credenciales de acceso

| Rol | Correo electrónico | Contraseña |
| :--- | :--- | :--- |
| **Cliente** | `julio@ciro.com` | `123456` |
| **Administrador** | `admin@ciro.com` | `123456` |


## Dónde empezar

- [Guía MVC](docs/MVC.md) explica el recorrido de una petición, los datos de cada pantalla y cómo añadir una sección.
- [Mapa del código](docs/Mapa.md) enumera los puntos de entrada, modelos, servicios y recursos de interfaz.
- [Pruebas locales](tests/mvc.php) comprueban las capas sin iniciar la web.
- [Pruebas HTTP](tests/http.mjs) recorren el sitio y la API con una sesión de carrito independiente.

## Ejecutar en XAMPP

1. Coloca la carpeta en `C:\xampp\htdocs\ProjectCiro` e inicia Apache y MariaDB. Usa PHP 8.1 o posterior con PDO MySQL y mbstring. Activa las reglas de reescritura para las rutas de la API.
2. Configura `config/.env` con las claves `HOST`, `DBNAME`, `USER` y `PASS`. Para una instalación nueva, usa el nombre de base de datos que aparece en `config/db_schema.sql` y `config/db_seed.sql`. Si lo cambias, revisa también las instrucciones SQL de creación y selección.
3. Abre [la portada local](http://localhost/ProjectCiro/). En una instalación vacía, `Database::inicialize()` ejecuta el esquema y los datos iniciales. En una existente comprueba las columnas de joyas y preferencias. No vuelvas a cargar los datos de ejemplo sobre una tienda en uso.
4. Abre [la tienda](http://localhost/ProjectCiro/index.php?action=shop) y [el estado de la API](http://localhost/ProjectCiro/api/health).

Los estilos compilados están en `public/src/output.css`. Si añades clases de Tailwind, ejecuta desde `public/` los comandos `npm install` y `npx @tailwindcss/cli -i ./src/styles.css -o ./src/output.css --minify`. Las hojas de `public/css/` se sirven directamente.

## Configuración por entorno

- **Correo.** En local, sin `APP_URL` y con acceso por loopback, las solicitudes de recuperación se guardan en la subcarpeta `ProjectCiro-mail` del directorio temporal de PHP. Para correo real configura `APP_URL` con la URL HTTPS de la tienda sin `index.php`, `MAIL_FROM` y el transporte de `mail()`. El formulario de contacto tiene un flujo independiente y todavía responde 503 al enviar.
- **reCAPTCHA.** Consulta `config/recaptcha.example.ini` para configurar las claves propias del dominio. No publiques los secretos ni actives la configuración de prueba en producción.
- **Imágenes.** Conserva `public/images/jewels/` al desplegar. El usuario de PHP necesita poder escribir en esa carpeta. La galería guarda las rutas de los archivos.
- **Datos.** Las comprobaciones de columnas pueden requerir permisos de modificación del esquema. Haz copia de la base de datos antes de desplegar una actualización. Conserva los archivos de configuración privados fuera de Git.

## Comprobar cambios

Desde la raíz, en PowerShell con XAMPP y Node.js 22 o posterior instalado, ejecuta:

```powershell
C:\xampp\php\php.exe tests/mvc.php
node tests/http.mjs