# MusicStream — Plataforma de música (PHP + MySQL)

Plataforma web de música con el catálogo de Babasónicos: búsqueda, reproductor y registro de usuarios.
Proyecto académico (parcial) — Ingeniería en Sistemas de Información, UCP.

## Funcionalidades

- **Catálogo** de canciones y álbumes, cargado de forma asíncrona con `fetch`.
- **Búsqueda** del lado del servidor por título, álbum, artista o género (JOIN entre canciones y álbumes).
- **Reproductor** en JavaScript: playlist, play/pausa, anterior/siguiente, barra de progreso y recuerda la última canción escuchada (`localStorage`).
- **Registro de usuarios** con nombre y email: valida el email, reconoce usuarios existentes y mantiene la sesión para mostrar un saludo personalizado.
- **Panel de control** para dar de alta canciones.
- Diseño responsive.

## Tecnologías

- **Backend:** PHP 7.4+ con mysqli y sesiones
- **Base de datos:** MySQL / MariaDB
- **Frontend:** HTML5, CSS3, JavaScript (Fetch API)

## Seguridad aplicada

- Consultas preparadas (`prepare` + `bind_param`) en el registro de usuarios y el alta de canciones, para prevenir inyección SQL.
- Validación de email del lado del servidor con `filter_var`.
- Escape de la salida con `htmlspecialchars()`, para prevenir XSS.

## Base de datos

- `ldb_albumes`: álbumes (nombre, artista, género, portada)
- `ldb_canciones`: canciones, relacionadas con su álbum por clave foránea
- `ldb_usuarios`: usuarios registrados (nombre, email)

## Estructura del proyecto
```
LDB_parcial_PLP3/
├── index.php
├── perfil.php
├── suscribirse.php
├── ldb_assets/
│   └── ldb_images/
├── ldb_css/
│   └── ldb_estilos.css
├── ldb_database/
│   ├── ldb_datos.sql
│   └── ldb_estructura.sql
├── ldb_includes/
│   ├── ldb_conexion.php
│   ├── ldb_galeria.php
│   ├── ldb_formulario.php
│   └── ldb_crud.php
└── ldb_js/
    └── ldb_script.js
```


## Cómo ejecutarlo

1. Importar `ldb_database/ldb_estructura.sql` y luego `ldb_datos.sql` en MySQL o MariaDB.
2. Configurar los datos de conexión en `ldb_includes/ldb_conexion.php`.
3. Copiar el proyecto en un servidor local (XAMPP, LAMPP o WAMP) y abrir `index.php`.

## Próximas mejoras

- Edición y borrado de canciones desde el panel.
- Consultas preparadas también en la búsqueda.
- Credenciales de la base en variables de entorno.
- Favoritos por usuario.

---

Desarrollado por **Lucía Benítez** · [LinkedIn](https://www.linkedin.com/in/lucia-b-324a4927a) · [Portfolio](https://portafolio-luciadev.vercel.app/)
