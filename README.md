# Sistema Escolar MVC — PHP puro + MySQL

Base inicial para un sistema escolar independiente por colegio.

## Tecnología

- PHP 8+
- MySQL / MariaDB
- PDO
- MVC simple
- Rutas amigables con `.htaccess`
- TailwindCSS por CDN
- JavaScript vanilla

## Instalación rápida

1. Sube todo el contenido de esta carpeta al `public_html` del colegio.
2. Crea una base de datos MySQL.
3. Importa:
   - `database/schema.sql`
   - `database/seed.sql`
4. Edita `config.php` con los datos reales del hosting.
5. Ingresa a `/login`.

## Usuario inicial

```text
Correo: admin@colegio.test
Clave: Admin123*
```

Cambia esta clave apenas ingreses.

## Estructura base

```text
Core/          Núcleo: router, auth, helpers, middleware
Controlador/   Controladores Ctr...
Modelo/        Modelos Md... y conexión PDO
Vista/         Layouts, login y módulos
public/        CSS, JS, imágenes, íconos
storage/       Archivos subidos, backups y logs
database/      SQL inicial y actualizaciones
```
