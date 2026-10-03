SIGE - Sistema Integral de Gestión Estudiantil
Integrantes
*Saray Cerquera Vallejo
*Luisa Maria Lopez Castro
*Maria Fernanda Tenorio Salas 

Descripción del proyecto
Problemática

El Programa de Administración de Sistemas Informáticos maneja una gran cantidad de información relacionada con sus estudiantes. Aunque parte de esta información se encuentra disponible en los sistemas institucionales, otros datos están distribuidos en diferentes fuentes y formatos, como hojas de cálculo, actas, formularios, documentos y registros administrados por diferentes dependencias o funcionarios.

Esta dispersión dificulta la consulta y el seguimiento de la trayectoria integral de los estudiantes, ya que la información académica, las tutorías, solicitudes, actividades de investigación, extensión, cultura, deporte, prácticas y trabajos de grado puede encontrarse en diferentes lugares. Esto puede generar dificultades para acceder oportunamente a la información y aumentar el riesgo de tener datos incompletos, duplicados o desactualizados.

Solución propuesta

SIGE (Sistema Integral de Gestión Estudiantil) es una plataforma web propuesta para organizar y centralizar información relevante de los estudiantes del Programa de Administración de Sistemas Informáticos.

La solución busca complementar los sistemas institucionales existentes, integrando información proveniente de diferentes fuentes y procesos para facilitar su consulta y seguimiento. El sistema contempla diferentes roles y permisos de acceso, de manera que cada usuario pueda consultar o gestionar únicamente la información correspondiente a sus funciones.

Actualmente, el proyecto se encuentra en una etapa inicial de desarrollo enfocada en la construcción de las vistas y la estructura visual del sistema. Se han diseñado las interfaces correspondientes a los diferentes módulos que conforman SIGE, dejando preparada la estructura para la implementación posterior de la lógica, conexión con datos y demás funcionalidades.

Documento de Análisis y Diseño

El Documento de Análisis y Diseño contiene la descripción de la problemática, la solución propuesta, los requerimientos del sistema, el mapa de navegación, los diseños preliminares y los modelos correspondientes al proyecto.
Documento de Análisis y Diseño: https://docs.google.com/document/d/1stHL8Pff35MGwZAr4qTm0CeuIV-M6rDxJckJ6sRO0ZE/edit?usp=sharing

Instalación y ejecución
Requisitos
Para ejecutar el proyecto se requiere tener instalado:

PHP
Composer
Laravel
Git

1. Clonar el repositorio
git clone https://github.com/SarayUnal/Proyecto_Web_26-2.git

Ingresar a la carpeta del proyecto:
cd Proyecto_Web

2. Instalar las dependencias

Instalar las dependencias de PHP:
composer install

3. Configurar el archivo .env
Crear el archivo .env a partir del archivo .env.example.
En Windows se puede realizar una copia de:
.env.example
y cambiar su nombre a:
.env

5. Generar la clave de Laravel
php artisan key:generate

7. Ejecutar el proyecto
Iniciar el servidor de desarrollo:
php artisan serve
Luego acceder desde el navegador a:
http://127.0.0.1:8000

Nota: Actualmente el proyecto se encuentra en una etapa de desarrollo de las interfaces. No se requiere configuración de base de datos, migraciones o seeders, ya que estas funcionalidades aún no han sido implementadas.

Estrategia de trabajo con ramas

Para organizar el desarrollo se utilizará una estrategia basada en ramas de Git.

Rama main
La rama main contendrá las versiones principales y estables del proyecto.

Ramas de funcionalidades
Cada integrante podrá trabajar sus cambios en una rama independiente.

Se utilizará la siguiente convención:
feature/nombre-funcionalidad

Módulos del sistema

Actualmente se han diseñado las vistas correspondientes a los principales módulos de SIGE:

Inicio
Consulta de estudiantes
Información general
Información académica
Perfil de ingreso y egreso
Tutorías e intervenciones
Solicitudes al Comité Asesor
Interacción interdisciplinar
Trabajo de grado
Práctica empresarial
Información consolidada y reportes

Las funcionalidades de conexión con datos y gestión de la información serán implementadas en etapas posteriores del proyecto.

Estado del proyecto

En desarrollo — etapa de construcción de interfaces.

Actualmente se cuenta con la estructura inicial del proyecto y las vistas correspondientes a los módulos definidos. El desarrollo posterior contempla la incorporación de la lógica del sistema, gestión de datos, permisos por roles y demás funcionalidades establecidas en el Documento de Análisis y Diseño.
