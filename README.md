# Proyecto Final | Libreria Online |

## Descripcion
Portal web para consultar el catálogo de libros y autores de una librería

## Funcionalidades Realizadas
* **Catalogo de Libros**: Visualizacion de titulos con detalles de precio, categoria y autores asociados.
* **Directorio de Autores**: Listado de escritores con estadisticas sobre su produccion literaria.
* **Buscador Dinamico**: Sistema de filtrado por texto y categoria gestionado mediante JavaScript.
* **Sistema de Contacto**: Formulario con validacion de datos y almacenamiento persistente en la tabla contacto.
* **Gestion de Datos**: Consultas seguras mediante el uso de PDO y sentencias preparadas.
* **Interfaz Adaptable**: Diseño responsivo basado en rejillas para compatibilidad con dispositivos moviles.

## Herramientas y Tecnologias
* **PHP 8**: Logica del lado del servidor.
* **MySQL**: Gestion de base de datos relacional.
* **PDO**: Acceso seguro a datos.
* **Bootstrap 5**: Maquetacion y componentes de interfaz.
* **JavaScript**: Lógica de busqueda en el cliente y validaciones.
* **CSS3**: Estilos y personalizacion visual.

---

## Tecnologías utilizadas

- **PHP 8+** — lógica del servidor
- **MySQL** — base de datos (`dblibreria`)
- **PDO** — conexión y consultas seguras a la BD
- **Bootstrap 5** — diseño responsive
- **Bootstrap Icons** — iconografía
- **JavaScript (Vanilla)** — buscador en tiempo real, validación de formulario
- **CSS personalizado** — estilos adicionales

---

## Estructura del proyecto

```
libreria/
├── config/
│   └── conexion.php
├── includes/
│   ├── header.php
│   └── footer.php
├── css/
│   └── estilos.css
├── js/
│   └── scripts.js
├── index.php
├── autores.php
├── contacto.php
├── setup.sql
└── README.md
```
---