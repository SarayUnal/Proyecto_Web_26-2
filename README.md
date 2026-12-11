# INTEGRA – Sistema Integral de Gestión y Seguimiento Estudiantil

## 1. Descripción del proyecto

INTEGRA (Sistema Integral de Gestión y Seguimiento Estudiantil) es una aplicación web desarrollada para centralizar y facilitar la administración de la información académica y administrativa de los estudiantes.

El sistema busca solucionar los problemas relacionados con la dispersión de información en diferentes documentos, archivos y plataformas institucionales, permitiendo consultar, registrar, actualizar y gestionar la información desde un único entorno.

## 2. Problemática

La información de los estudiantes se encuentra distribuida en diferentes sistemas institucionales, archivos de Excel, documentos y registros administrativos.

Esta situación dificulta la consulta de información, genera posibles duplicidades y aumenta el tiempo necesario para realizar procesos administrativos y académicos.

INTEGRA propone una solución centralizada que permite organizar la información, controlar el acceso según los roles de usuario y facilitar la gestión de los procesos relacionados con los estudiantes.

## 3. Objetivo general

Desarrollar una aplicación web que permita centralizar, administrar y consultar la información académica y administrativa de los estudiantes, facilitando los procesos institucionales mediante funcionalidades de gestión, importación de datos, consultas externas y generación de reportes.

## 4. Tecnologías utilizadas

| Tecnología | Descripción |
|---|---|
| PHP 8.1 o superior | Lenguaje de programación del backend. |
| Laravel 9 | Framework principal del proyecto. |
| MySQL | Sistema gestor de bases de datos. |
| HTML5 | Estructura de las vistas. |
| CSS3 | Estilos de la aplicación. |
| Bootstrap 5 | Diseño y componentes visuales. |
| JavaScript | Interactividad y validaciones del cliente. |
| Blade | Motor de plantillas de Laravel. |
| Composer | Gestión de dependencias de PHP. |
| Node.js y NPM | Gestión de dependencias del frontend. |
| Laravel UI | Autenticación de usuarios. |
| Laravel Excel | Importación y exportación de archivos Excel. |
| DomPDF | Generación de documentos PDF. |
| Laravel HTTP Client | Comunicación con servicios externos. |
| Git y GitHub | Control de versiones. |

## 5. Requisitos del entorno

Antes de instalar y ejecutar INTEGRA, es necesario contar con:

- PHP 8.1 o superior.
- Composer.
- MySQL 8.0 o compatible.
- Node.js y NPM.
- Git.
- Servidor local como XAMPP.
- Visual Studio Code o cualquier editor de código.

### Extensiones de PHP

Se recomienda tener habilitadas las siguientes extensiones:

- OpenSSL.
- PDO.
- PDO MySQL.
- Mbstring.
- Tokenizer.
- XML.
- Ctype.
- JSON.
- BCMath.
- Fileinfo.
- GD.
- ZIP.

Para verificar las versiones instaladas:

```bash
php -v
composer -V
node -v
npm -v
```

## 6. Instalación y configuración del proyecto

### 6.1. Clonar el repositorio

```bash
git clone https://github.com/SarayUnal/Proyecto_Web_26-2.git
```

Ingresar a la carpeta:

```bash
cd Proyecto_Web_26-2
```

### 6.2. Instalar dependencias de PHP

```bash
composer install
```

### 6.3. Instalar dependencias de JavaScript

```bash
npm install
```

### 6.4. Configurar el archivo de entorno

Crear el archivo `.env` a partir del archivo de ejemplo.

En Windows:

```bash
copy .env.example .env
```

En Linux o macOS:

```bash
cp .env.example .env
```

### 6.5. Crear y configurar la base de datos

Iniciar MySQL y crear una base de datos llamada `SIGE`:

```sql
CREATE DATABASE SIGE;
```

Configurar los datos de conexión en el archivo `.env`:

```env
APP_NAME=INTEGRA
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=SIGE
DB_USERNAME=root
DB_PASSWORD=
```

Los valores de usuario y contraseña deben coincidir con la configuración local de MySQL.

### 6.6. Generar la clave de aplicación

```bash
php artisan key:generate
```

### 6.7. Ejecutar las migraciones

```bash
php artisan migrate
```

Este comando crea las tablas necesarias para el funcionamiento del sistema.

### 6.8. Ejecutar los seeders

```bash
php artisan db:seed
```

Los seeders registran los datos iniciales necesarios para el funcionamiento del sistema, incluyendo roles, usuarios y perfiles de prueba.

Si se necesita reconstruir completamente la base de datos:

```bash
php artisan migrate:fresh --seed
```

**Importante:** este último comando elimina los registros existentes antes de volver a crear las tablas y ejecutar los seeders. Utilizarlo únicamente cuando se desee realizar una instalación desde cero.

### 6.9. Configurar el almacenamiento

```bash
php artisan storage:link
```

Este comando crea el enlace simbólico necesario para acceder a los archivos almacenados en el disco público de Laravel.

### 6.10. Compilar los recursos del frontend

```bash
npm run build
```

Durante el desarrollo también se puede utilizar:

```bash
npm run dev
```

### 6.11. Limpiar las cachés

```bash
php artisan optimize:clear
```

### 6.12. Ejecutar el servidor

```bash
php artisan serve
```

Abrir el navegador en:

http://127.0.0.1:8000

## 7. Usuarios y credenciales de prueba

El sistema dispone de usuarios iniciales creados mediante los seeders para comprobar el funcionamiento de la autenticación y los permisos según el rol.

| Rol | Usuario (login) | Contraseña |
|---|---|---|
| Dirección | direccion | Sige12345 |
| Profesor | profesor | Sige12345 |
| Estudiante | neichmann | 39412482774 |
| Estudiante | lkeeling | 79203490247 |

**Consideraciones:**

- El campo utilizado para iniciar sesión es `login`.
- Las contraseñas de los estudiantes corresponden a los documentos configurados en los seeders.
- Las credenciales son exclusivamente para el entorno de demostración.
- Se recomienda cambiar las contraseñas en cualquier entorno diferente al de pruebas.

## 8. Roles y control de acceso

INTEGRA implementa autenticación y control de acceso mediante tres roles principales.

### Dirección

Cuenta con permisos administrativos para consultar y gestionar la información general de los estudiantes y realizar operaciones administrativas autorizadas.

### Profesor

Cuenta con permisos para consultar información relacionada con sus responsabilidades académicas y los estudiantes asociados a sus asignaciones.

### Estudiante

Cuenta con permisos para consultar y gestionar su propia información, así como acceder a los datos y reportes habilitados para su perfil.

### Seguridad

El sistema utiliza autenticación, middleware y validaciones en los controladores para controlar el acceso a las funcionalidades.

Las restricciones se aplican tanto a las opciones disponibles en las interfaces como a las rutas y operaciones del backend.

Cuando un usuario intenta acceder a una funcionalidad para la cual no tiene autorización, el sistema impide el acceso.

## 9. Importación de archivos Excel

INTEGRA integra dos fuentes externas de información mediante archivos Excel:

- `EstudiantesActivos.xlsx`.
- `Admitidos.xlsx`.

El proceso de importación permite incorporar y actualizar información institucional.

### Estudiantes activos

El archivo `EstudiantesActivos.xlsx` contiene información de los estudiantes activos.

El proceso permite:

1. Seleccionar y cargar el archivo.
2. Verificar su estructura y las columnas requeridas.
3. Validar los datos recibidos.
4. Identificar estudiantes mediante su documento de identidad.
5. Crear registros cuando el estudiante no existe.
6. Actualizar información cuando el estudiante ya está registrado.
7. Identificar registros que no pueden procesarse.
8. Presentar un resumen del resultado de la importación.

### Admitidos

El archivo `Admitidos.xlsx` contiene información relacionada con los estudiantes admitidos.

El proceso permite:

1. Seleccionar y cargar el archivo.
2. Verificar la existencia de la hoja correspondiente.
3. Identificar los registros mediante el documento del estudiante.
4. Validar la información recibida.
5. Registrar o actualizar los perfiles de admisión.
6. Evitar la creación de registros duplicados.
7. Identificar los registros que presentan errores.
8. Presentar un resumen del proceso.

### Consideraciones

Las importaciones están destinadas a los usuarios autorizados.

Los archivos deben conservar la estructura esperada por el sistema para permitir su procesamiento.

Se recomienda utilizar copias de los archivos institucionales para realizar pruebas y evitar modificaciones sobre las fuentes originales.

## 10. Integración con la API de historia académica

INTEGRA cuenta con una integración con un servicio externo institucional para consultar la historia académica de los estudiantes.

**Endpoint utilizado:**

```text
https://gaia.manizales.unal.edu.co/api_web/api/historia_academica/{periodo}
```

El parámetro `{periodo}` corresponde al periodo académico que se desea consultar.

Ejemplo:

```text
https://gaia.manizales.unal.edu.co/api_web/api/historia_academica/2025_1
```

### Funcionamiento

1. El usuario ingresa al apartado de historia académica.
2. El sistema identifica al usuario autenticado y su rol.
3. Se determinan los estudiantes cuya información está autorizado a consultar.
4. Se selecciona el año académico.
5. El sistema realiza las solicitudes correspondientes a los periodos académicos.
6. La API devuelve la información disponible.
7. El sistema interpreta los registros y los relaciona mediante el documento del estudiante.
8. La información se presenta en la interfaz.

Para cada año se consultan los dos periodos:

- Primer periodo: `YYYY_1`.
- Segundo periodo: `YYYY_2`.

La comunicación con el servicio externo cuenta con un tiempo de espera de 20 segundos.

### Consideraciones

La historia académica corresponde a información proveniente de una fuente externa institucional.

Por esta razón, los datos obtenidos mediante la API son de consulta y no deben modificarse manualmente desde los formularios de INTEGRA.

La disponibilidad de la información depende del funcionamiento del servicio externo.

## 11. Validaciones y seguridad

El sistema implementa mecanismos para proteger la información y garantizar la integridad de los registros.

Entre ellos se encuentran:

- Autenticación de usuarios.
- Control de acceso según el rol.
- Protección de rutas mediante middleware.
- Validaciones del lado del cliente.
- Validaciones del lado del servidor.
- Comprobación de campos obligatorios.
- Validación de formatos y tipos de datos.
- Validación de longitudes y rangos.
- Validación de registros existentes.
- Comprobación de relaciones entre registros.
- Restricciones de acceso a la información de los estudiantes.
- Restricción de operaciones según los permisos del usuario.

Las validaciones del backend se realizan mediante las herramientas proporcionadas por Laravel, especialmente `$request->validate()`.

Esto permite verificar nuevamente los datos recibidos antes de almacenarlos en la base de datos.

## 12. Reportes y exportaciones

INTEGRA permite generar reportes para facilitar la consulta, consolidación y análisis de la información de los estudiantes.

### Reportes PDF

Se utiliza DomPDF para generar documentos PDF con información organizada del perfil integral del estudiante.

### Reportes Excel

Se utiliza Laravel Excel para exportar información en hojas de cálculo.

Los reportes permiten consultar y descargar información de acuerdo con los permisos del usuario.

## 13. Gráficas estadísticas

INTEGRA incorpora gráficas para representar información y facilitar su interpretación.

Entre los datos que se pueden visualizar se encuentran:

- Solicitudes más frecuentes.
- Participación en actividades interdisciplinares.

Las gráficas permiten observar los registros de manera visual y apoyar el análisis de la información.

Las estadísticas administrativas están disponibles para el rol Dirección, de acuerdo con los permisos establecidos.

## 14. Estructura general del proyecto

El proyecto utiliza la estructura convencional de Laravel.

| Directorio | Descripción |
|---|---|
| `app/Models` | Modelos y relaciones de la base de datos. |
| `app/Http/Controllers` | Controladores y lógica del sistema. |
| `app/Imports` | Clases utilizadas para importar archivos Excel. |
| `app/Exports` | Clases utilizadas para exportar información. |
| `database/migrations` | Migraciones para crear las tablas. |
| `database/seeders` | Datos iniciales y usuarios de prueba. |
| `resources/views` | Vistas Blade. |
| `resources/css` | Hojas de estilos. |
| `resources/js` | Archivos JavaScript. |
| `routes` | Definición de las rutas. |
| `public` | Recursos públicos del sistema. |
| `storage` | Almacenamiento de archivos y registros de Laravel. |

## 15. Control de versiones y trabajo colaborativo

El proyecto utiliza Git y GitHub para administrar el código fuente y llevar un registro de los cambios realizados durante el desarrollo.

**Repositorio:**

https://github.com/SarayUnal/Proyecto_Web_26-2.git

La rama principal de entrega es `main`, donde se integra la versión final del aplicativo.

Se utilizan ramas para organizar el desarrollo de funcionalidades y facilitar la integración de los cambios.

### Crear una rama

```bash
git checkout -b feature/nombre-funcionalidad
```

### Agregar los cambios

```bash
git add .
```

### Crear un commit

```bash
git commit -m "Descripción de los cambios realizados"
```

### Enviar la rama al repositorio

```bash
git push origin feature/nombre-funcionalidad
```

Después de verificar los cambios, se pueden integrar mediante un Pull Request hacia la rama principal `main`.

## 16. Documentación del proyecto

La documentación correspondiente al análisis y diseño del sistema se encuentra disponible en:

https://docs.google.com/document/d/18CLIVYCKNhGIRpuL8TcQ9ZWgh3UGAt141fTWvTAbj58/edit?usp=sharing

En este documento se presenta la problemática, los objetivos, los requisitos funcionales y no funcionales, los roles, el modelo de datos, la navegación y el diseño de las interfaces de INTEGRA.

## 17. Ejecución del proyecto

Una vez completada la instalación, se puede ejecutar la aplicación siguiendo estos pasos:

1. Iniciar el servicio MySQL.
2. Abrir una terminal en la carpeta del proyecto.
3. Ejecutar:

```bash
php artisan serve
```

4. Abrir el navegador en:

```text
http://127.0.0.1:8000
```

5. Iniciar sesión con alguna de las credenciales de prueba disponibles.

Para trabajar en modo desarrollo con los recursos del frontend:

```bash
npm run dev
```

## 18. Estado del proyecto

INTEGRA cuenta con autenticación y control de acceso por roles, gestión de información estudiantil, validaciones del lado del cliente y del servidor, importación de datos desde archivos Excel, integración con la API institucional de historia académica, generación de reportes PDF y Excel, y visualización de gráficas estadísticas.

El desarrollo busca ofrecer una herramienta centralizada que facilite la administración de la información y permita mejorar los procesos de consulta, seguimiento y gestión estudiantil.

---

**INTEGRA – Sistema Integral de Gestión y Seguimiento Estudiantil**

Proyecto académico – Programación con Tecnologías Web.
