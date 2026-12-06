# Sistema de Biblioteca Digital

Proyecto académico desarrollado con **Laravel 13**, **PHP 8.3** y **MySQL**. El sistema permite administrar los recursos de una biblioteca y gestionar el acceso de sus usuarios según los roles y permisos asignados.

## Descripción del proyecto

El Sistema de Biblioteca Digital centraliza la administración de libros, categorías, estudiantes, docentes, usuarios y reservas. También permite revisar solicitudes de libros y consultar reportes para apoyar el control de las actividades de la biblioteca.

La aplicación cuenta con control de acceso mediante autenticación, roles y permisos.

## Tecnologías utilizadas

- Laravel 13
- PHP 8.3 o superior
- MySQL
- HTML y CSS
- Composer
- Node.js y npm
- Git y GitHub

## Funcionalidades principales

- **Autenticación:** inicio y cierre de sesión.
- **Panel principal:** resumen de información y acceso a los módulos permitidos.
- **Usuarios:** creación, consulta, edición y eliminación de usuarios.
- **Roles y permisos:** administración de roles y asignación de permisos.
- **Estudiantes:** registro y administración de información estudiantil.
- **Docentes:** registro y administración de docentes.
- **Categorías:** organización de los libros por categorías.
- **Libros:** consulta del catálogo y administración de libros.
- **Reservas:** gestión de reservas y actualización de su estado.
- **Solicitudes:** registro y revisión de solicitudes de libros.
- **Reportes:** consulta y exportación de información y estadísticas.

## Requisitos previos

Antes de instalar el proyecto, asegúrese de tener:

- PHP 8.3 o superior.
- Composer.
- MySQL y un administrador de base de datos, como phpMyAdmin.
- Node.js y npm.
- Git.

## Instalación y configuración

1. Clonar el repositorio:

   ```bash
   git clone https://github.com/Ifk1tiie/sistema-biblioteca.git
   ```

2. Entrar a la carpeta del proyecto:

   ```bash
   cd sistema-biblioteca
   ```

3. Instalar las dependencias de PHP:

   ```bash
   composer install
   ```

4. Crear el archivo de configuración:

   En Windows:

   ```powershell
   copy .env.example .env
   ```

   En Linux o macOS:

   ```bash
   cp .env.example .env
   ```

5. Crear una base de datos MySQL llamada `sistema_biblioteca` desde phpMyAdmin o desde MySQL.

6. Editar el archivo `.env` y configurar la conexión:

   ```env
   APP_NAME="Sistema de Biblioteca"
   APP_URL=http://127.0.0.1:8000

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=sistema_biblioteca
   DB_USERNAME=root
   DB_PASSWORD=
   ```

   Ajuste el usuario y la contraseña según la configuración de MySQL de su equipo.

7. Generar la clave de la aplicación:

   ```bash
   php artisan key:generate
   ```

8. Ejecutar las migraciones:

   ```bash
   php artisan migrate
   ```

9. Instalar las dependencias de JavaScript y compilar los recursos:

   ```bash
   npm install
   npm run build
   ```

## Ejecutar el sistema

Iniciar el servidor local de Laravel:

```bash
php artisan serve
```

Abrir en el navegador:

```
http://127.0.0.1:8000
```

## Capturas de pantalla

Las siguientes imágenes muestran las principales pantallas del sistema. Se guardarán en la carpeta `docs/capturas/` del repositorio.

### 1. Inicio de sesión

![Pantalla de inicio de sesión](docs/capturas/01-inicio-sesion.png)

### 2. Panel principal

![Panel principal](docs/capturas/02-panel-principal.png)

### 3. Administración de usuarios

![Administración de usuarios](docs/capturas/03-usuarios.png)

### 4. Roles y permisos

![Administración de roles](docs/capturas/04-roles.png)

![Administración de permisos](docs/capturas/05-permisos.png)

### 5. Estudiantes y docentes

![Administración de estudiantes](docs/capturas/06-estudiantes.png)

![Administración de docentes](docs/capturas/07-docentes.png)

### 6. Catálogo de libros y categorías

![Catálogo de libros](docs/capturas/08-libros.png)

![Categorías](docs/capturas/09-categorias.png)

### 7. Reservas y solicitudes

![Reservas](docs/capturas/10-reservas.png)

![Solicitudes de libros](docs/capturas/11-solicitudes.png)

### 8. Reportes

![Reportes del sistema](docs/capturas/12-reportes.png)

> Nota: para que las imágenes aparezcan en GitHub, los archivos deben guardarse con estos nombres dentro de `docs/capturas/`.

## Seguridad y control de acceso

El sistema utiliza autenticación para proteger las secciones privadas. El acceso a los módulos administrativos se controla mediante roles y permisos, de modo que cada usuario pueda utilizar las funciones que le corresponden.

## Equipo de desarrollo

Proyecto académico realizado en equipo.

## Repositorio

[GitHub: sistema-biblioteca](https://github.com/Ifk1tiie/sistema-biblioteca)
