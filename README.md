# MusicStream - Plataforma de Música Online (Babasónicos)

Proyecto web desarrollado en PHP, MySQL, JavaScript y CSS, especializado en canciones de Babasónicos. Incluye gestión de usuarios, CRUD de canciones, suscripción, galería, reproductor y diseño responsive con paleta azul.

## Características principales
- Catálogo de canciones y álbumes de Babasónicos
- Búsqueda dinámica de canciones
- Registro y login de usuarios (con perfil y suscripción)
- Panel de administración (CRUD) para canciones
- Modal para agregar canciones (sin recargar la página, usando AJAX)
- Reproductor de música integrado
- Diseño responsive y moderno (paleta azul)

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

## Instalación y uso
1. Clona o descarga el repositorio.
2. Importa la base de datos desde `ldb_database/ldb_estructura.sql` y `ldb_database/ldb_datos.sql` en tu gestor MySQL/MariaDB.
3. Configura la conexión en `ldb_includes/ldb_conexion.php` (usuario, contraseña, base de datos).
4. Ejecuta el proyecto en un servidor local (XAMPP/LAMPP/WAMP) y accede a `index.php` desde el navegador.

## Requisitos
- PHP 7.4+
- MySQL/MariaDB
- Servidor web local (XAMPP, LAMPP, WAMP, etc.)


## Tecnologías utilizadas y justificación

- **PHP**: Permite crear páginas web dinámicas y manejar la lógica del servidor, como la gestión de usuarios, sesiones y operaciones CRUD. Es ideal para proyectos educativos y de prototipado rápido.
- **MySQL/MariaDB**: Sistema de gestión de bases de datos relacional, ampliamente usado y compatible con PHP. Permite almacenar usuarios, canciones, álbumes y toda la información de la plataforma de forma estructurada y eficiente.
- **HTML5**: Estructura semántica y moderna para la web, asegurando accesibilidad y compatibilidad.
- **CSS3**: Personalización visual avanzada, responsive design y uso de variables para mantener una paleta azul coherente y profesional.
- **JavaScript (vanilla)**: Añade interactividad en el frontend, como el reproductor, la actualización dinámica de la galería y el uso de AJAX para operaciones CRUD sin recargar la página.
- **AJAX (fetch API)**: Permite enviar y recibir datos entre el cliente y el servidor de forma asíncrona, mejorando la experiencia de usuario al evitar recargas completas.
- **XAMPP/LAMPP/WAMP**: Entornos de desarrollo local que facilitan la ejecución y pruebas del proyecto en cualquier sistema operativo.

### ¿Por qué estas tecnologías?
- Son libres, ampliamente documentadas y fáciles de instalar en cualquier entorno.
- Permiten un desarrollo modular y escalable.
- Facilitan la integración entre frontend y backend.
- Son ideales para proyectos académicos y prototipos funcionales.



---
¡Disfruta de la música de Babasónicos en tu propia plataforma online!
