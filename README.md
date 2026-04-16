# 📇 ContactsApp - PHP & PostgreSQL

Una aplicación web de gestión de contactos multi-usuario, construida con **PHP Vanilla**, **PostgreSQL** y **Bootstrap 5**. 

Este proyecto está diseñado aplicando buenas prácticas de desarrollo Backend, seguridad contra vulnerabilidades comunes y una interfaz de usuario fluida y responsiva. 

## ✨ Características Principales

* **Sistema Multi-usuario:** Registro, Login y Logout de usuarios. Cada usuario tiene su propia agenda privada.
* **CRUD Completo:** Añadir, leer, editar y eliminar contactos.
* **Notificaciones Flash:** Sistema de alertas asíncronas para dar feedback al usuario (mensajes de éxito, error, etc.) que se auto-destruyen.
* **Preservación del Estado:** Los formularios no pierden los datos si hay un error de validación.
* **Diseño Responsivo:** UI oscura y moderna gracias al tema *Darkly* de Bootswatch.

## 🛡️ Seguridad Implementada

* **Prevención de Inyecciones SQL:** Uso exclusivo de PDO con sentencias preparadas (`prepare`/`execute`).
* **Protección contra IDOR:** Validación estricta a nivel de base de datos (`WHERE usuario_id = ?`) para garantizar que un usuario no pueda acceder, editar o borrar contactos de terceros manipulando las URLs.
* **Prevención XSS:** Saneamiento de datos de salida mediante `htmlspecialchars()` en todas las vistas.
* **Cifrado de Contraseñas:** Uso de `password_hash()` (Bcrypt) nativo de PHP.
* **Gestión de Sesiones:** Rutas protegidas mediante un "Guardián de Sesión" y uso de patrón Singleton para optimizar las conexiones a la base de datos.

---

## 🚀 Instalación y Puesta en Marcha

Sigue estos pasos para ejecutar el proyecto en tu entorno local.

### 1. Requisitos Previos
* **PHP** 
* **PostgreSQL** 

### 2. Configurar la Base de Datos

Crea con PostgreSQL una base de datos vacía.

Ejecuta el contenido del archivo `setup.sql` incluido en la raíz del proyecto.

En la raíz del proyecto, haz una copia del archivo `config.example.php` y renómbralo a `config.php`.

Abre `config.php` e introduce las credenciales de tu servidor PostgreSQL:

```php
define('DB_HOST', '127.0.0.1');
define('DB_PORT', '5432'); 
define('DB_NAME', 'tu_base_de_datos');
define('DB_USER', 'tu_usuario_postgres'); 
define('DB_PASS', 'tu_contraseña');    
```
*(Nota: El archivo `config.php` está añadido al `.gitignore` para proteger tus credenciales).*

### 3. Ejecutar el servidor PHP

Por ejemplo, el integrado con PHP
```bash
php -S localhost:8000
```

## 📁 Estructura del Proyecto

```text
contactsapp/
├── partials/          # Fragmentos de UI reutilizables (navbar, head)
├── static/            # Archivos estáticos
│   ├── css/           # Estilos personalizados sobrescribiendo Bootstrap
│   ├── img/           # Imágenes y logos
│   └── js/            # Scripts (ej. autodismiss para alertas flash)
├── Database.php       # Conexión PDO a PostgreSQL (Patrón Singleton)
├── config.example.php # Plantilla de variables de conexión
├── setup.sql          # Script de creación de tablas
├── index.php          # Landing page (Registro / Login)
├── home.php           # Panel principal y listado de contactos 
├── add.php            # Lógica y vista para añadir contactos 
├── edit.php           # Lógica y vista para editar contactos 
├── delete.php         # Lógica oculta para eliminar contactos 
├── signup.php         # Lógica y vista de registro
└── login.php          # Lógica y vista de inicio de sesión
```

## 🤝 Contribuciones
Este proyecto es un ejercicio de aprendizaje y desarrollo Backend. Si ves algo que se pueda mejorar, ¡los Pull Requests son bienvenidos!
