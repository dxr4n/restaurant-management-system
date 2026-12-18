# Restaurant Management System

Sistema web de gestión de restaurantes.

## Tecnologías

- PHP
- MySQL / MariaDB
- HTML5
- CSS3
- JavaScript
- Bootstrap

## Arquitectura

- Modelo-Vista-Controlador (MVC).
- Separación de responsabilidades.
- Configuración centralizada de la base de datos.

## Configuración del entorno de desarrollo

### Requisitos

- XAMPP.
- PHP con extensión MySQLi habilitada.
- MySQL o MariaDB.

### Base de datos

1. Iniciar Apache y MySQL desde XAMPP.
2. Crear una base de datos llamada `sistema_restaurante`.
3. Importar el archivo `database/sistema_restaurante.sql` utilizando MySQL Workbench.

El archivo SQL contiene la estructura de las tablas, sus relaciones y datos de prueba.

### Conexión

La conexión con MySQL se configura en:

`config/database.php`

Los parámetros de conexión para el entorno local son:

| Parámetro | Valor |
|---|---|
| Servidor | localhost |
| Puerto | 3306 |
| Base de datos | sistema_restaurante |
| Usuario | root |
| Contraseña | Vacía |

La conexión utiliza MySQLi orientado a objetos y establece la codificación `utf8mb4`.

**Nota:** Estos parámetros corresponden al entorno local de desarrollo y deben ajustarse según la configuración de cada instalación.

## Funcionalidades planificadas

- Gestión de mesas.
- Gestión de productos y categorías.
- Administración de pedidos.
- Facturación y caja.
- Reportes de ventas.

## Estado

En desarrollo.