# SIGE - Sistema Integral de Gestión Estudiantil

## Integrante

- Saray Cerquera Vallejo

## Descripción del proyecto

### Problemática

El Programa de Administración de Sistemas Informáticos maneja una gran cantidad de información relacionada con sus estudiantes. Aunque parte de esta información se encuentra disponible en los sistemas institucionales, otros datos están distribuidos en diferentes fuentes y formatos, como hojas de cálculo, actas, formularios, documentos y registros administrados por diferentes dependencias o funcionarios.

Esta dispersión dificulta la consulta y el seguimiento de la trayectoria integral de los estudiantes, ya que la información académica, las tutorías, solicitudes, actividades de investigación, extensión, cultura, deporte, prácticas y trabajos de grado puede encontrarse en diferentes lugares. Esto puede generar dificultades para acceder oportunamente a la información y aumentar el riesgo de tener datos incompletos, duplicados o desactualizados.

### Solución propuesta

SIGE (Sistema Integral de Gestión Estudiantil) es una aplicación web desarrollada para organizar y centralizar información relevante de los estudiantes del Programa de Administración de Sistemas Informáticos.

La solución busca complementar los sistemas institucionales existentes, integrando información proveniente de diferentes fuentes y procesos para facilitar su consulta y seguimiento. El sistema contempla diferentes roles y permisos de acceso, de manera que cada usuario pueda consultar o gestionar la información correspondiente a sus funciones.

Durante el desarrollo se pasó de una estructura inicial enfocada en las interfaces a una aplicación web con conexión a base de datos, modelos, controladores, relaciones y operaciones CRUD para la gestión de la información.

## Documento de Análisis y Diseño

El Documento de Análisis y Diseño contiene la descripción de la problemática, la solución propuesta, los requerimientos del sistema, el mapa de navegación, los diseños de las interfaces y los modelos correspondientes al proyecto.

Documento de Análisis y Diseño: [https://docs.google.com/document/d/18CLIVYCKNhGIRpuL8TcQ9ZWgh3UGAt141fTWvTAbj58/edit?usp=sharing](https://docs.google.com/document/d/18CLIVYCKNhGIRpuL8TcQ9ZWgh3UGAt141fTWvTAbj58/edit?usp=sharing)

## Tecnologías utilizadas

Para el desarrollo de SIGE se utilizaron las siguientes tecnologías:

- **PHP 8.1 o superior:** Lenguaje de programación del lado del servidor.
- **Laravel 9:** Framework utilizado para la estructura de la aplicación, rutas, controladores, modelos y validaciones.
- **MySQL:** Sistema gestor de bases de datos.
- **HTML5:** Estructura de las interfaces.
- **CSS3:** Diseño y personalización de los estilos.
- **Bootstrap 5:** Framework para la construcción de interfaces adaptables.
- **JavaScript:** Funcionalidades e interacciones del lado del cliente.
- **Composer:** Administrador de dependencias de PHP.
- **Git y GitHub:** Control de versiones y almacenamiento del repositorio.

## Instalación y ejecución

### Requisitos

Para ejecutar el proyecto se requiere tener instalado:

- PHP 8.1 o superior.
- Composer.
- MySQL.
- Git.
- Un entorno de desarrollo local, como Laragon o XAMPP.

Laravel y las demás dependencias de PHP se instalan desde Composer.

### 1. Clonar el repositorio

Ejecutar el siguiente comando:

```bash
git clone https://github.com/SarayUnal/Proyecto_Web_26-2.git
```

Ingresar a la carpeta del proyecto:

```bash
cd Proyecto_Web_26-2
```

### 2. Instalar las dependencias

Instalar las dependencias de PHP:

```bash
composer install
```

### 3. Configurar el archivo .env

Crear el archivo `.env` a partir del archivo `.env.example`.

En Windows se puede realizar una copia de `.env.example` y cambiar el nombre de la copia a `.env`.

Configurar los datos de conexión a MySQL dentro del archivo `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=Proyecto_Web
DB_USERNAME=root
DB_PASSWORD=
```

Crear previamente en MySQL una base de datos con el nombre indicado en `DB_DATABASE`, o utilizar otro nombre y actualizar la configuración.

### 4. Generar la clave de Laravel

Ejecutar:

```bash
php artisan key:generate
```

### 5. Ejecutar las migraciones

Crear las tablas de la base de datos:

```bash
php artisan migrate
```

### 6. Ejecutar el proyecto

Iniciar el servidor de desarrollo:

```bash
php artisan serve
```

Luego acceder desde el navegador a:

[http://127.0.0.1:8000](http://127.0.0.1:8000)

## Orden recomendado de configuración y uso

Después de instalar y ejecutar el proyecto, se recomienda seguir este orden para registrar la información y utilizar correctamente los módulos de SIGE.

### 1. Crear los roles

Ingresar al módulo de gestión de roles y registrar los roles utilizados por el sistema:

- Estudiante.
- Profesor.
- Dirección.

Estos registros deben crearse primero porque los usuarios se relacionan con un rol mediante la base de datos.

### 2. Registrar los usuarios

Después de crear los roles, se pueden registrar los usuarios y asignarles el rol correspondiente.

Cada usuario cuenta con credenciales como:

- Login.
- Correo institucional.
- Contraseña.
- Rol asignado.

### 3. Registrar y consultar la información del sistema

Después de crear los usuarios y asignarles sus respectivos registros de estudiante o profesor, se puede ingresar la información de admisión y completar los datos de los diferentes módulos, como tutorías e intervenciones, solicitudes, interacción interdisciplinar, trabajos de grado y prácticas empresariales. Finalmente, desde el módulo de consulta de estudiantes se puede buscar un estudiante y visualizar su perfil con la información registrada en el sistema.

## Estrategia de trabajo con ramas

Para organizar el desarrollo se utilizó una estrategia basada en ramas de Git, permitiendo trabajar de manera independiente en cada funcionalidad.

### Rama main

La rama `main` se utilizó para mantener la versión integrada del proyecto, incorporando los cambios revisados y completados.

### Ramas de funcionalidades

Se creó una rama independiente para trabajar en cada funcionalidad del sistema. Una vez finalizado el desarrollo correspondiente, los cambios se integraban a la rama `main` mediante la fusión (*merge*).

Se utilizó la siguiente convención para nombrar las ramas:

```text
feature/nombre-funcionalidad
```

Esta estrategia permitió organizar el trabajo, separar los cambios por funcionalidad y mantener una versión integrada del proyecto.

## Módulos del sistema

SIGE cuenta con los siguientes módulos y funcionalidades desarrolladas:

- **Inicio:** Página principal de acceso a las diferentes secciones del sistema.
- **Consulta de estudiantes:** Búsqueda de estudiantes y acceso a su información.
- **Información general:** Registro, consulta y actualización de datos personales y sociodemográficos.
- **Información académica:** Consulta de información relacionada con la trayectoria académica.
- **Perfil de ingreso y egreso:** Gestión de información relacionada con la admisión y el perfil del estudiante.
- **Tutorías e intervenciones:** Registro y consulta de intervenciones realizadas por los profesores.
- **Solicitudes al Comité Asesor:** Gestión de solicitudes, decisiones, actas, observaciones y soportes.
- **Interacción interdisciplinar:** Registro de actividades de investigación, semilleros, pasantías, cultura, deporte y eventos.
- **Trabajo de grado:** Gestión de información relacionada con los trabajos de grado y sus responsables.
- **Práctica empresarial:** Registro y consulta de información relacionada con las prácticas.
- **Información consolidada y reportes:** Presentación de un perfil estudiantil que reúne información de diferentes módulos.
- **Gestión de usuarios y roles:** Administración de usuarios y clasificación según los roles de Estudiante, Profesor y Dirección.

## Cambios e implementación realizada

Durante el desarrollo se incorporaron funcionalidades para pasar de las interfaces iniciales a una aplicación conectada a una base de datos.

Entre los principales cambios se encuentran:

- Implementación de la estructura de Laravel y organización de rutas, controladores y modelos.
- Creación de migraciones y relaciones entre las entidades de la base de datos MySQL.
- Implementación de operaciones CRUD (crear, consultar, actualizar y eliminar, según corresponda) para la gestión de los registros.
- Incorporación de los roles de Estudiante, Profesor y Dirección.
- Implementación de validaciones para los formularios y mensajes de respuesta en español.
- Desarrollo de la búsqueda de estudiantes y de la vista de perfil estudiantil con información consolidada.
- Integración de los módulos de solicitudes, intervenciones, admisión, prácticas, trabajos de grado e interacción interdisciplinaria.
- Adaptación de las interfaces para trabajar con los datos almacenados en la base de datos.

## Estado del proyecto

En desarrollo — etapa de implementación e integración de funcionalidades.

Actualmente, SIGE cuenta con una estructura web desarrollada en Laravel, conexión con MySQL, modelos, migraciones, controladores y funcionalidades de gestión de información en los módulos implementados.

El proyecto continúa sujeto a ajustes y mejoras para completar las funcionalidades, fortalecer la gestión de permisos según los roles y ampliar la integración de información proveniente de las fuentes institucionales.

---

**SIGE - Sistema Integral de Gestión Estudiantil**
