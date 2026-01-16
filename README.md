# Sistema de Gestión de Pacientes

Sistema web completo para la administración de pacientes médicos, desarrollado con una arquitectura MVC ligera en PHP nativo (sin frameworks pesados) y una interfaz moderna con TailwindCSS.

![Gestion Pacientes](https://via.placeholder.com/800x400?text=Gestion+Pacientes+Preview) 
<!-- Puedes reemplazar la URL de arriba con una captura real de tu proyecto -->

## 🚀 Características

*   **CRUD Completo**: Crear, Leer, Actualizar y Eliminar pacientes.
*   **Autenticación**: Login seguro con JWT (JSON Web Tokens).
*   **API RESTful**: Backend separado totalmente del Frontend.
*   **Frontend Moderno**: Interfaz SPA (Single Page Application) con TailwindCSS y modo oscuro.
*   **Base de Datos**: Gestión eficiente con MySQL y PDO.
*   **Extras**: Paginación, búsqueda en tiempo real y validaciones visuales.

## 🛠️ Tecnologías Utilizadas

*   **Backend**: PHP 8.1+, POO, MVC, JWT.
*   **Base de Datos**: MySQL 8.0.
*   **Frontend**: HTML5, Vanilla JavaScript (Fetch API), TailwindCSS 3, Bootstrap 5 (para componentes complejos).
*   **Gestión de Dependencias**: Composer.

## 📋 Requisitos Previos

*   PHP >= 8.0 instalado en tu sistema.
*   Composer instalado.
*   MySQL servidor corriendo.
*   Git.

## 🔧 Instalación y Configuración

Sigue estos pasos para desplegar el proyecto localmente:

### 1. Clonar el repositorio
```bash
git clone https://github.com/wilsonder/pruebaa_tecnica_pacientes.git
cd pruebaa_tecnica_pacientes
```

### 2. Instalar dependencias
```bash
composer install
```

### 3. Configurar entorno
Copia el archivo de ejemplo y configura tus credenciales de base de datos (`.env`):
```bash
cp .env.example .env
```
Edita el archivo `.env` y ajusta `DB_HOST`, `DB_NAME`, `DB_USER` y `DB_PASS` según tu configuración local.

### 4. Base de Datos
Tienes dos opciones para crear las tablas y datos iniciales:

**Opción A: Automática (Script de Migración)**
```bash
php migrate.php
```

**Opción B: Manual (SQL)**
Importa el contenido del archivo `sql/schema.sql` en tu gestor de base de datos favorito (phpMyAdmin, Workbench, DBeaver).

### 5. Iniciar Servidor
Levanta el servidor interno de PHP apuntando a la carpeta pública:
```bash
php -S localhost:8000 -t public
```

### 6. ¡Listo!
Abre tu navegador y visita: [http://localhost:8000](http://localhost:8000)

## 👤 Credenciales de Acceso

Para ingresar por primera vez, usa el usuario administrador por defecto que se crea con la migración:

*   **Email**: `admin@example.com`
*   **Contraseña**: `1234567890`

## 📂 Estructura del Proyecto

*   `app/`: Lógica del Backend (Controladores, Modelos, Router).
*   `public/`: Archivos públicos (punto de entrada, HTML, CSS, JS).
*   `sql/`: Scripts SQL de esquema y datos semilla.
*   `tests/`: Pruebas unitarias con PHPUnit.
