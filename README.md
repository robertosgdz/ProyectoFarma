# PFarma

Aplicación web para gestionar el catálogo de productos y los pedidos de una farmacia: buscar productos por nombre, marca o categoría, darlos de alta y editarlos, y llevar el seguimiento de cada pedido.

La desarrollé a medida para un cliente. Este repositorio usa una base de datos de ejemplo con productos, marcas y pedidos inventados.

![Lista de productos filtrada por categoría](docs/productos.png)

**Tecnologías:** PHP 8, MySQL, MVC sin framework, Bootstrap 5 y Docker.

## Qué hace

- **Inicio de sesión.** Solo los usuarios registrados ven y modifican los datos.
- **Productos.**
  - Lista con marca, categorías, IVA, precios y peso.
  - Búsqueda por producto (nombre, referencia o código EAN-13), por marca o por categoría.
  - Alta y edición en un mismo formulario: la marca y el IVA se eligen de una lista, las categorías se marcan con casillas y el precio con IVA se calcula solo.
  - Borrado con confirmación.
- **Pedidos.** Estado (en proceso o listo), productos que faltan, observaciones, incidencias y seguimiento.

| Editar un producto | Pedidos |
|---|---|
| ![Formulario de edición de un producto](docs/editar.png) | ![Lista de pedidos](docs/pedidos.png) |

## Cómo funciona

```mermaid
flowchart LR
    N[Navegador] --> I[index.php]
    I --> F[Controlador frontal]
    F --> C[Controladores<br>usuarios · productos · pedidos]
    C --> M[Modelos]
    M --> DB[(MySQL)]
    C --> V[Vistas]
```

- **Controlador frontal.** Todas las peticiones entran por `index.php?controlador=...&action=...`. Solo se ejecutan las acciones de una lista, y cada una indica si necesita sesión.
- **Modelos.** Acceden a MySQL con consultas preparadas: lo que escribe el usuario nunca forma parte del SQL.
- **Vistas.** Plantillas PHP con Bootstrap; todo lo que viene de la base de datos se escapa antes de mostrarlo.

## Seguridad

| Riesgo | Medida |
|---|---|
| Inyección SQL | Consultas preparadas en todos los modelos |
| Contraseñas robadas de la base de datos | Se guardan cifradas con `password_hash` |
| Acceso sin iniciar sesión | Las acciones de productos y pedidos exigen sesión |
| Ejecutar funciones desde la URL | El controlador frontal solo acepta acciones de una lista |
| XSS (código en los textos) | Salidas escapadas con `htmlspecialchars` |
| CSRF (formularios enviados desde otra web) | Token en cada formulario; los borrados solo por POST |
| Fijación de sesión | Nuevo identificador de sesión al iniciarla |
| Acceso a archivos internos | Apache bloquea las carpetas de código y la base de datos queda fuera de la carpeta pública |

## Instalación

Necesitas [Docker Desktop](https://www.docker.com/products/docker-desktop/).

```powershell
git clone https://github.com/robertosgdz/ProyectoFarma.git
cd ProyectoFarma
docker compose up -d --build
```

Abre http://localhost:8088 y entra con el usuario de prueba **demo** y la contraseña **demo1234**.

La primera vez, MySQL carga la base de datos de ejemplo de `database/proyectofarma.sql`. Para volver a empezar con los datos originales:

```powershell
docker compose down -v
docker compose up -d
```

**Sin Docker (XAMPP):** copia la carpeta `app` dentro de `htdocs`, importa `database/proyectofarma.sql` desde phpMyAdmin y abre `http://localhost/app`. Por defecto se conecta a MySQL como `root` sin contraseña; se puede cambiar con las variables de entorno `DB_HOST`, `DB_USER`, `DB_PASSWORD` y `DB_NAME`.

## Estructura

| Carpeta | Contenido |
|---|---|
| `app/index.php` | Punto de entrada: sesión, cabecera y controlador frontal |
| `app/controller` | Controlador frontal y controladores de usuarios, productos y pedidos |
| `app/model` | Conexión y consultas a MySQL |
| `app/view` | Pantallas |
| `app/includes` | Funciones de seguridad (escapado, sesión y token CSRF) |
| `database` | Base de datos de ejemplo |
| `docker` | Configuración de Apache |

## Limitaciones

- Los usuarios se crean directamente en la base de datos: no hay pantalla de registro ni de administración de usuarios.
- Todos los usuarios tienen los mismos permisos.
- No hay tests automáticos.
