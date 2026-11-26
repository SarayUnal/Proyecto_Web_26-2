# SIGE – Sistema Integral de Gestión Estudiantil

## 1. Descripción del proyecto

SIGE (Sistema Integral de Gestión Estudiantil) es una aplicación web desarrollada para centralizar y facilitar la administración de la información académica y administrativa de los estudiantes.

El sistema busca solucionar los problemas relacionados con la dispersión de información en diferentes documentos, archivos y plataformas institucionales, permitiendo consultar, registrar, actualizar y gestionar la información desde un único entorno.

La aplicación permite administrar estudiantes, usuarios, docentes, solicitudes, tutorías, proyectos de grado, prácticas, interacciones interdisciplinarias e información académica.

## 2. Problemática

La información de los estudiantes se encuentra distribuida en diferentes sistemas institucionales, archivos de Excel, documentos y registros administrativos.

Esta situación dificulta la consulta de información, genera posibles duplicidades y aumenta el tiempo necesario para realizar procesos administrativos y académicos.

SIGE propone una solución centralizada que permite organizar la información, controlar el acceso según los roles de usuario y facilitar la gestión de los procesos relacionados con los estudiantes.

## 3. Objetivo general

Desarrollar una aplicación web que permita centralizar, administrar y consultar la información académica y administrativa de los estudiantes, facilitando los procesos institucionales mediante módulos de gestión, importación de datos, consultas externas y generación de reportes.

## 4. Tecnologías utilizadas

| Tecnología | Descripción |
|---|---|
| PHP 8.1 o superior | Lenguaje de programación del backend. |
| Laravel 9 | Framework principal del proyecto. |
| MySQL | Sistema gestor de bases de datos. |
| HTML5 | Estructura de las vistas. |
| CSS3 | Estilos de la aplicación. |
| Bootstrap 5 | Diseño y componentes visuales. |
| JavaScript | Interactividad de las interfaces. |
| Composer | Gestión de dependencias de PHP. |
| Node.js y NPM | Gestión de dependencias del frontend. |
| Laravel UI | Autenticación de usuarios. |
| Laravel Excel | Importación y exportación de archivos Excel. |
| DomPDF | Generación de documentos PDF. |
| Laravel HTTP Client | Comunicación con servicios externos. |
| Git y GitHub | Control de versiones y trabajo colaborativo. |

## 5. Requisitos para ejecutar el proyecto

Antes de instalar el sistema, es necesario contar con:

- PHP 8.1 o superior.
- Composer.
- Node.js y NPM.
- MySQL.
- Un servidor local como XAMPP.
- Git.
- Visual Studio Code o cualquier editor de código.

## 6. Instalación del proyecto

### 6.1. Clonar el repositorio

Abrir una terminal y ejecutar:

    git clone https://github.com/SarayUnal/Proyecto_Web_26-2.git

Ingresar a la carpeta del proyecto:

    cd Proyecto_Web_26-2

### 6.2. Instalar dependencias de PHP

    composer install

### 6.3. Instalar dependencias de JavaScript

    npm install

### 6.4. Configurar el archivo de entorno

En Windows:

    copy .env.example .env

En Linux o macOS:

    cp .env.example .env

### 6.5. Configurar la base de datos

Crear una base de datos en MySQL. Por ejemplo:

    CREATE DATABASE Proyecto_Web;

Abrir el archivo `.env` y configurar los datos de conexión:

    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=Proyecto_Web
    DB_USERNAME=root
    DB_PASSWORD=

Los valores de usuario y contraseña deben coincidir con la configuración local de MySQL.

### 6.6. Generar la clave de aplicación

    php artisan key:generate

### 6.7. Ejecutar las migraciones

    php artisan migrate

### 6.8. Ejecutar los seeders

    php artisan db:seed

Los seeders permiten registrar información inicial necesaria para el funcionamiento del sistema, como roles y usuarios de prueba.

Entre los seeders del proyecto se encuentran:

- RoleSeeder
- UserSeeder
- DirectionSeeder
- TeacherSeeder
- StudentSeeder

Si se necesita reconstruir completamente la base de datos desde cero, se puede ejecutar:

    php artisan migrate:fresh --seed

**Importante:** Este último comando elimina todas las tablas y los registros existentes antes de volver a crearlos. No debe ejecutarse si se desea conservar información.

### 6.9. Compilar los recursos del frontend

Para compilar los archivos CSS y JavaScript:

    npm run build

Durante el desarrollo también se puede utilizar:

    npm run dev

### 6.10. Ejecutar el servidor

    php artisan serve

Abrir el navegador en:

    http://127.0.0.1:8000

## 7. Usuarios de prueba

El sistema cuenta con usuarios de prueba para ingresar con diferentes roles y comprobar las restricciones de acceso.

| Rol | Usuario | Contraseña |
|---|---|---|
| Dirección | direccion | Sige12345 |
| Profesor | profesor | Sige12345 |
| Estudiante | amalia | Sige12345 |
| Estudiante | lcrist | 35296169814 |

**Importante:** El campo de acceso utilizado por el sistema es `login`.

Las credenciales anteriores corresponden a los datos de prueba definidos para el proyecto. Si se modifican los seeders, las credenciales pueden cambiar.

## 8. Roles del sistema

### Dirección

Tiene permisos administrativos y puede consultar información general de los estudiantes, gestionar diferentes módulos y acceder a funcionalidades de seguimiento y reportes.

### Profesor

Puede acceder a las funcionalidades relacionadas con su labor académica y consultar la información de los estudiantes que tiene asignados, de acuerdo con los permisos establecidos.

### Estudiante

Puede consultar su propia información y acceder a las funcionalidades habilitadas para su perfil.

El sistema utiliza autenticación y validación de roles para evitar que un usuario acceda a funcionalidades que no le corresponden.


## 9. Importación de archivos Excel

El sistema cuenta con funcionalidades para importar información desde archivos Excel, facilitando el registro y la actualización de los datos de los estudiantes.

Se contemplan dos archivos principales:

### EstudiantesActivos.xlsx

Contiene información de los estudiantes activos.

El proceso de importación permite buscar los registros mediante el documento de identidad y crear o actualizar la información correspondiente.

### Admitidos.xlsx

Contiene información de los estudiantes admitidos.

La importación permite registrar y actualizar los perfiles de admisión, evitando la creación de registros duplicados mediante la identificación del documento.

Estas funcionalidades permiten reducir el registro manual de información y facilitar la incorporación de datos al sistema.

## 10. Integración con la API de historia académica

SIGE cuenta con una integración con un servicio externo institucional para consultar la historia académica de los estudiantes.

Endpoint utilizado:

    https://gaia.manizales.unal.edu.co/api_web/api/historia_academica/

La integración utiliza el cliente HTTP de Laravel para realizar las solicitudes al servicio externo.

### Funcionamiento

1. El usuario ingresa al módulo de historia académica.
2. El sistema identifica el rol del usuario.
3. Se determina qué información puede consultar.
4. Se selecciona el año académico que se desea consultar.
5. El sistema realiza las solicitudes correspondientes a los periodos académicos.
6. La información recibida se presenta en la interfaz.

Para cada año se consultan los dos periodos:

- Primer periodo: `YYYY_1`.
- Segundo periodo: `YYYY_2`.

La comunicación con el servicio externo cuenta con un tiempo de espera de 20 segundos.

La historia académica se consulta desde el servicio institucional, por lo que no corresponde a información que el sistema deba modificar directamente.

## 11. Validaciones y seguridad

El sistema implementa diferentes mecanismos para proteger la información y controlar el acceso a las funcionalidades.

Entre ellos se encuentran:

- Autenticación de usuarios.
- Control de acceso según el rol.
- Validaciones en los formularios.
- Restricciones de acceso desde los controladores.
- Protección de las rutas.
- Validación de los datos recibidos.
- Control de acceso a la información de los estudiantes.
- Restricción de funcionalidades según los permisos del usuario.

Las validaciones del backend se realizan mediante las herramientas proporcionadas por Laravel, especialmente `$request->validate()`.

## 12. Reportes y exportaciones

El sistema permite generar reportes para facilitar la consulta y el análisis de la información.

### Reportes PDF

Se utiliza DomPDF para generar documentos PDF con información del sistema.

### Reportes Excel

Se utiliza Laravel Excel para exportar información en hojas de cálculo.

Estas funcionalidades permiten obtener información organizada para su revisión y utilización en procesos administrativos.

## 13. Gráficos estadísticos

SIGE incorpora gráficos para representar información de los módulos y facilitar su interpretación.

Entre los datos que se pueden visualizar se encuentran:

- Información de solicitudes.
- Interacciones interdisciplinarias.

Los gráficos permiten observar los registros de manera visual y apoyar el análisis de la información.


## 14. Control de versiones y trabajo colaborativo

El proyecto utiliza Git y GitHub para administrar el código fuente y llevar un registro de los cambios realizados durante el desarrollo.

Repositorio:

https://github.com/SarayUnal/Proyecto_Web_26-2.git

Se recomienda trabajar mediante ramas para organizar las funcionalidades y posteriormente integrar los cambios en la rama principal `main`.

Ejemplo de creación de una rama:

    git checkout -b feature/nombre-funcionalidad

Agregar los cambios:

    git add .

Crear un commit:

    git commit -m "Descripción de los cambios realizados"

Enviar la rama al repositorio:

    git push origin feature/nombre-funcionalidad

Después de verificar los cambios, se pueden integrar mediante un Pull Request hacia la rama `main`.

## 15. Documentación del proyecto

La documentación correspondiente al análisis y diseño del sistema se encuentra disponible en el siguiente enlace:

https://docs.google.com/document/d/18CLIVYCKNhGIRpuL8TcQ9ZWgh3UGAt141fTWvTAbj58/edit?usp=sharing

## 16. Orden recomendado para ejecutar el proyecto

Para evitar problemas durante la instalación, se recomienda seguir este orden:

1. Clonar el repositorio.
2. Ingresar a la carpeta del proyecto.
3. Ejecutar `composer install`.
4. Ejecutar `npm install`.
5. Crear el archivo `.env`.
6. Configurar la conexión con MySQL.
7. Ejecutar `php artisan key:generate`.
8. Ejecutar `php artisan migrate`.
9. Ejecutar `php artisan db:seed`.
10. Ejecutar `npm run build`.
11. Iniciar el servidor con `php artisan serve`.
12. Ingresar desde el navegador a `http://127.0.0.1:8000`.

## 17. Estado del proyecto

SIGE integra funcionalidades para la gestión de información estudiantil y procesos académicos y administrativos.

La aplicación cuenta con módulos de administración, autenticación, control de roles, importación de información desde Excel, consulta de historia académica mediante una API externa, generación de reportes y visualización de gráficos.

El desarrollo busca ofrecer una herramienta centralizada que facilite la administración de la información y permita mejorar los procesos de consulta y seguimiento de los estudiantes.

---

**SIGE – Sistema Integral de Gestión Estudiantil**

Proyecto académico – Programación con Tecnologías Web.
