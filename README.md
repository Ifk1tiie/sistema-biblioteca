# Sistema de Gestión de Biblioteca Digital

Proyecto semestral de Desarrollo Web — Universidad Tecnológica de Panamá (UTP), Facultad de Ingeniería en Sistemas Computacionales. II semestre de 2026. Grupo 1S3122.

## Integrantes

- Nohelis Castro
- Ambar Greco
- Hanna Licona
- Adriana Mendoza

## Descripción

Aplicación web para administrar el catálogo y las existencias de una biblioteca, gestionar usuarios y perfiles académicos, realizar reservas y préstamos, tramitar solicitudes y consultar reportes. El sistema distingue los permisos de lectores, estudiantes, docentes y administradores, y utiliza la arquitectura MVC de Laravel.

## Tecnologías

| Componente | Tecnología |
|---|---|
| Backend | PHP 8.3.28, Laravel 13.44.1 |
| Base de datos | SQLite 3.40.0, Eloquent ORM |
| Interfaz | Blade, HTML, CSS (tema Coffee), JavaScript |
| Dependencias | Composer |
| Imágenes | GD |
| Reportes | PhpSpreadsheet (XLSX) |
| Criptografía | Hashing de Laravel, OpenSSL RSA-SHA256 |
| Pruebas | PHPUnit, Artisan |

## Funcionalidades

- Inicio de sesión, registro, cierre de sesión y control de acceso por roles y permisos.
- CRUD de usuarios, roles, permisos, estudiantes, profesores, libros y categorías.
- Validación de CIP único dentro de cada módulo académico.
- Búsqueda por título, autor y tema; filtros por categoría y disponibilidad.
- Carga de portadas, generación de miniaturas y persistencia de rutas.
- Reservas de 1 a 30 días, retiro en 48 horas, entrega, cancelación, vencimiento y devolución.
- Reporte de reservas por fechas y exportación del catálogo y reportes a Excel.
- Estadísticas de préstamos por período para estudiantes y docentes.
- Préstamos interbibliotecarios y solicitudes de libros agotados o externos.
- Página pública informativa y portal de estudiantes y profesores.
- Contratos criptográficos, firma digital de entregas y clase de conexión a la base de datos.

## Arquitectura y estructura

```text
app/
  Contracts/          # Contratos criptográficos
  Http/Controllers/   # Controladores MVC
  Http/Middleware/    # Control de permisos
  Http/Requests/      # Validación
  Models/             # Modelos Eloquent
  Services/           # Lógica de negocio, Excel, imágenes y criptografía
  Policies/           # Autorización de reservas
config/               # Configuración
database/            # Migraciones y seeders
resources/views/      # Vistas Blade
routes/               # Rutas web y tareas programadas
storage/              # Archivos de aplicación
tests/                # Pruebas automatizadas
docs/capturas/        # Evidencias del proyecto
```

La capa de persistencia usa la conexión SQLite administrada por Laravel a través de `ApplicationDatabase`. Los servicios `ReservationService`, `ReservationReportService`, `AcademicProfileService`, `ImageService`, `BookExportService` y `LoanSignatureService` separan responsabilidades. `PasswordHasher` y `DigitalSigner` extienden `CryptographicService`; sus implementaciones usan el hashing de Laravel y OpenSSL respectivamente.

## Instalación local (Windows / PowerShell)

Requisitos: Git, PHP 8.3 compatible con las dependencias, Composer, extensiones PHP necesarias (incluidas SQLite, PDO, GD y OpenSSL), y un navegador. WampServer es opcional si se utiliza el servidor de Artisan.

```powershell
git clone https://github.com/Ifk1tiie/sistema-biblioteca.git
cd sistema-biblioteca
composer install
Copy-Item .env.example .env
php artisan key:generate
if (!(Test-Path database/database.sqlite)) { New-Item database/database.sqlite -ItemType File }
```

Para una instalación nueva, configura `BIBLIOTECA_ADMIN_PASSWORD` de forma privada antes del seeder (por ejemplo, en el archivo `.env` local), utilizando una contraseña propia segura. La configuración de ejemplo utiliza SQLite. No sobrescribas un `.env` ni una base de datos existentes al actualizar una instalación.

```powershell
php artisan migrate
php artisan db:seed
php artisan storage:link
php artisan loans:keys
php artisan serve
```

Abre `http://localhost:8000/`. La cuenta administrativa inicial utiliza `admin@biblioteca.local` y la contraseña que se configuró de forma privada. En otra terminal, ejecuta `php artisan schedule:work` para procesar el vencimiento de reservas. En Apache, configura el directorio público de la aplicación como `public/`.

## Seguridad y pruebas

Se aplican hashing de contraseñas, limitación de intentos de acceso, protección CSRF, escape de contenido Blade, consultas parametrizadas, validaciones, autorización por roles y permisos, transacciones y exportación segura de textos en Excel. La firma digital usa RSA-SHA256; las claves privadas y el archivo `.env` no deben publicarse. Conserva de forma privada la clave de aplicación y el almacenamiento de firma si necesitas restaurar la instalación completa.

Ejecuta las pruebas con:

```powershell
php artisan test
```

Resultado de la ejecución documentada: **40 pruebas aprobadas y 433 aserciones** (14.22 s). La revisión cubre los controles descritos; no constituye una auditoría de seguridad exhaustiva.

## Alcance y limitaciones

Los préstamos interbibliotecarios se administran de forma independiente al inventario local. Aprobar una solicitud de libro no incrementa automáticamente las existencias ni crea una reserva. El visor/editor de libros es opcional y no se implementó. Las evidencias corresponden a datos ficticios de demostración y a distintas etapas del desarrollo; las cifras del inventario y los permisos evolucionan conforme se ejecutan pruebas.

## Evidencias del funcionamiento

Las 48 capturas se organizan por módulo y operación. Cada una documenta una etapa de la prueba.


### Acceso y autenticación


**1. Inicio de sesión.** Formulario de autenticación con correo, contraseña y opción de recordar sesión. La contraseña se ha ocultado en la evidencia.

![Inicio de sesión](docs/capturas/1.png)


**1.1. Credenciales incorrectas.** El sistema rechaza el acceso cuando las credenciales no son válidas.

![Credenciales incorrectas](docs/capturas/1.1.png)


### Panel y catálogo


**2. Panel de administración.** El panel resume títulos, existencias, categorías, usuarios, roles y permisos.

![Panel de administración](docs/capturas/2.png)


**3. Catálogo de libros.** El catálogo presenta títulos, autores, categorías, costos, disponibilidad y opciones de búsqueda, filtrado y exportación.

![Catálogo de libros](docs/capturas/3.png)


**4. Administración de categorías.** Se muestran las categorías, los libros asociados y las acciones de gestión.

![Administración de categorías](docs/capturas/4.png)


### Usuarios, roles y permisos


**5. Administración de usuarios.** Listado de cuentas y roles con acciones de registro, edición y eliminación.

![Administración de usuarios](docs/capturas/5.png)


**5.2. Formulario de registro de usuario.** La cuenta se crea con nombre, correo, contraseña y roles.

![Formulario de registro de usuario](docs/capturas/5.2.png)


**5.1. Usuario registrado.** El sistema confirma el registro exitoso de una cuenta de prueba.

![Usuario registrado](docs/capturas/5.1.png)


**5.3. Asignación del rol Estudiante.** La ficha académica vincula la cuenta y le asigna el rol Estudiante, conservando el rol Lector.

![Asignación del rol Estudiante](docs/capturas/5.3.png)


**6. Administración de roles.** Los roles agrupan permisos y determinan el alcance de acceso.

![Administración de roles](docs/capturas/6.png)


**7. Administración de permisos.** Se muestran los permisos disponibles en la etapa inicial del proyecto.

![Administración de permisos](docs/capturas/7.png)


### Estudiantes


**8.1. Formulario de registro.** El formulario incluye CIP, nombres, apellidos, carrera, fecha de nacimiento y cuenta asociada.

![Formulario de registro](docs/capturas/8.1.png)


**8. Estudiante registrado.** La ficha queda registrada y se muestra en el listado.

![Estudiante registrado](docs/capturas/8.png)


**8.2. Validación de CIP duplicado.** El sistema rechaza el registro de otro estudiante con el mismo CIP.

![Validación de CIP duplicado](docs/capturas/8.2.png)


### Profesores


**9.1. Formulario de registro.** El formulario incorpora identificación, datos personales, departamento, especialidad y cuenta.

![Formulario de registro](docs/capturas/9.1.png)


**9. Profesor registrado.** El listado muestra la ficha académica del docente creado.

![Profesor registrado](docs/capturas/9.png)


**9.2. Validación de CIP duplicado.** El sistema impide duplicar la identificación dentro del módulo de profesores.

![Validación de CIP duplicado](docs/capturas/9.2.png)


### Reservas, préstamos y devoluciones


**10.1. Formulario de reserva.** El usuario selecciona el libro y la duración solicitada.

![Formulario de reserva](docs/capturas/10.1.png)


**10.1.1. Libros disponibles.** El selector presenta los libros con ejemplares disponibles para reservar.

![Libros disponibles](docs/capturas/10.1.1.png)


**10.2. Reserva registrada.** Se registra una reserva activa con fechas y plazo de retiro.

![Reserva registrada](docs/capturas/10.2.png)


**10.3. Gestión administrativa.** El administrador consulta el solicitante y puede registrar la entrega o cancelar.

![Gestión administrativa](docs/capturas/10.3.png)


**10.4. Préstamo registrado.** La entrega cambia el estado a En préstamo y establece la fecha prevista de devolución.

![Préstamo registrado](docs/capturas/10.4.png)


**10.5. Devolución registrada.** El estado cambia a Devuelto y se conserva el historial.

![Devolución registrada](docs/capturas/10.5.png)


**10.6. Reservas por tipo de usuario.** El listado diferencia registros de estudiantes, profesores y administrativos.

![Reservas por tipo de usuario](docs/capturas/10.6.png)


### Reportes y exportación a Excel


**11. Reporte de reservas.** Consulta por rango de fechas, libro, duración, usuario, tipo y estado.

![Reporte de reservas](docs/capturas/11.png)


**11.1. Exportación a Excel.** El archivo XLSX contiene el registro de prueba de la consulta.

![Exportación a Excel](docs/capturas/11.1.png)


### Portal académico y estadísticas


**12.0. Portal de estudiantes.** La estudiante consulta el catálogo, existencias y reservas sin mostrar módulos administrativos.

![Portal de estudiantes](docs/capturas/12.0.png)


**12.1. Reserva de estudiante.** La estudiante registra una reserva de Introducción a Python.

![Reserva de estudiante](docs/capturas/12.1.png)


**12.2. Reserva de docente.** El profesor registra una reserva de Química General.

![Reserva de docente](docs/capturas/12.2.png)


**12.3. Préstamos académicos activos.** Se registran las entregas a ambos usuarios académicos.

![Préstamos académicos activos](docs/capturas/12.3.png)


**12. Estadísticas por período.** Se muestran los libros más utilizados por estudiantes y docentes entre el 1 y el 6 de diciembre de 2026; cada grupo registra un préstamo de prueba.

![Estadísticas por período](docs/capturas/12.png)


### Préstamos interbibliotecarios


**13.1. Formulario de solicitud.** Registra título, autor, institución, solicitante, fechas y sentido del préstamo.

![Formulario de solicitud](docs/capturas/13.1.png)


**13.2. Solicitud registrada.** La ficha muestra los datos y el estado Pendiente.

![Solicitud registrada](docs/capturas/13.2.png)


**13.3. Préstamo interbibliotecario registrado.** La operación cambia el estado a En préstamo.

![Préstamo interbibliotecario registrado](docs/capturas/13.3.png)


**13. Listado interbibliotecario.** El listado permite consultar solicitudes y préstamos por estado.

![Listado interbibliotecario](docs/capturas/13.png)


### Solicitudes de libros no disponibles


**14.1. Formulario de solicitud.** Permite seleccionar un libro agotado o introducir un título externo, autor y motivo.

![Formulario de solicitud](docs/capturas/14.1.png)


**14. Solicitud registrada.** La estudiante solicita Lógica Matemática y consulta el estado Pendiente.

![Solicitud registrada](docs/capturas/14.png)


**14.3. Gestión de solicitudes pendientes.** El administrador puede aprobar o rechazar la solicitud.

![Gestión de solicitudes pendientes](docs/capturas/14.3.png)


**14.2. Solicitud aprobada.** Se registra la decisión administrativa sin modificar automáticamente el inventario.

![Solicitud aprobada](docs/capturas/14.2.png)


### Página pública


**15. Presentación de Biblioteca Digital.** La página describe el servicio y los beneficios de las bibliotecas digitales; la captura corresponde a una sesión autenticada.

![Presentación de Biblioteca Digital](docs/capturas/15.png)


**15.1. Tecnologías, contacto e integrantes.** La página presenta el stack, el contacto de demostración y las cuatro integrantes.

![Tecnologías, contacto e integrantes](docs/capturas/15.1.png)


### Portadas y miniaturas


**16. Carga de portada.** Se selecciona un archivo WebP desde el formulario de edición de un libro.

![Carga de portada](docs/capturas/16.png)


**16.1. Miniatura en el catálogo.** El sistema confirma la actualización y muestra la miniatura en el listado.

![Miniatura en el catálogo](docs/capturas/16.1.png)


### Firma digital y seguridad


**17. Firma digital del préstamo.** La interfaz muestra una firma válida RSA-SHA256 y la huella de la clave pública.

![Firma digital del préstamo](docs/capturas/17.png)


**17.1. Verificación mediante Artisan.** El comando confirma que la firma del préstamo de prueba es válida.

![Verificación mediante Artisan](docs/capturas/17.1.png)


**18. Protección de archivos sensibles.** La petición HTTP HEAD a .env mediante Apache devuelve 403 Forbidden.

![Protección de archivos sensibles](docs/capturas/18.png)


### Pruebas automatizadas


**19. Pruebas individuales.** La terminal muestra pruebas aprobadas de módulos, seguridad y validaciones.

![Pruebas individuales](docs/capturas/19.png)


**19.1. Resultado final.** La suite concluye con 40 pruebas aprobadas, 433 aserciones y una duración de 14.22 segundos.

![Resultado final](docs/capturas/19.1.png)


## Entregables

- Repositorio del proyecto: https://github.com/Ifk1tiie/sistema-biblioteca
- Informe semestral y diagramas UML: docs/Informe_Semestral_Biblioteca.pdf (incorporar el archivo PDF en esa ruta).
- Respaldo de la base de datos: https://drive.google.com/drive/folders/1ZXZSq9_JydxXyuuh6bpYQ11fnlUX1ueW?usp=sharing — biblioteca_semestral.sqlite y biblioteca_semestral.sql (copia saneada; requiere establecer nuevas contraseñas al restaurar).
- Video explicativo: https://drive.google.com/drive/folders/1ZXZSq9_JydxXyuuh6bpYQ11fnlUX1ueW?usp=sharing

> No publicar copias de `.env`, claves privadas, bases de datos con datos personales reales ni contraseñas. El contacto mostrado en la página pública es de demostración.
