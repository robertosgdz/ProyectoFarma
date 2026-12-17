<?php

function home()
{
    require_once("model/productos_model.php");
    $productoModel = new Productos_model();

    $busqueda = trim($_GET['search'] ?? '');
    $tipoBusqueda = $_GET['search_type'] ?? 'producto';
    if (!in_array($tipoBusqueda, ['producto', 'marca', 'categoria'], true)) {
        $tipoBusqueda = 'producto';
    }

    $productos = $productoModel->get_productos($busqueda, $tipoBusqueda);
    require_once("view/productos_view.php");
}

function insertar()
{
    guardar_producto(null);
}

function editar()
{
    $IDProducto = $_GET['IDProducto'] ?? '';
    if (!ctype_digit((string) $IDProducto)) {
        header("Location: index.php?controlador=productos&action=home");
        exit();
    }
    guardar_producto((int) $IDProducto);
}

// Formulario compartido: sin ID crea un producto, con ID lo edita.
function guardar_producto($IDProducto)
{
    require_once("model/productos_model.php");
    $productoModel = new Productos_model();
    $errores = [];

    if ($IDProducto !== null) {
        $producto = $productoModel->get_producto($IDProducto);
        if (!$producto) {
            $_SESSION['message'] = "El producto no existe";
            header("Location: index.php?controlador=productos&action=home");
            exit();
        }
    } else {
        $producto = [];
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        [$datos, $errores] = validar_producto($_POST, $productoModel);
        if (!$errores) {
            $ok = $IDProducto === null
                ? $productoModel->insertar_producto($datos)
                : $productoModel->actualizar_producto($IDProducto, $datos);
            if ($ok) {
                $_SESSION['message'] = $IDProducto === null ? "Producto creado correctamente" : "Producto actualizado correctamente";
                header("Location: index.php?controlador=productos&action=home");
                exit();
            }
            $errores[] = "No se ha podido guardar el producto.";
        }
        // Si hay errores, el formulario vuelve a mostrar lo que se había escrito.
        $producto = array_merge($producto, $_POST);
        $producto['categorias'] = $_POST['categorias'] ?? [];
    } else {
        $producto['categorias'] = array_filter(explode(',', $producto['IDCategoria'] ?? ''));
    }

    $marcas = $productoModel->get_marcas();
    $categorias = $productoModel->get_categorias();
    $impuestos = $productoModel->get_impuestos();
    require_once("view/producto_form_view.php");
}

// Comprueba lo que llega del formulario y lo deja listo para guardar.
// Devuelve [datos, errores]. El precio con IVA se calcula a partir del IVA elegido.
function validar_producto($post, $productoModel)
{
    $errores = [];
    $texto = fn ($campo) => trim((string) ($post[$campo] ?? ''));
    $numero = function ($campo, $nombre, $obligatorio) use ($post, &$errores) {
        $valor = str_replace(',', '.', trim((string) ($post[$campo] ?? '')));
        if ($valor === '') {
            if ($obligatorio) $errores[] = "$nombre es obligatorio.";
            return null;
        }
        if (!is_numeric($valor) || $valor < 0) {
            $errores[] = "$nombre tiene que ser un número positivo.";
            return null;
        }
        return (float) $valor;
    };

    $datos = [
        'Referencia' => $texto('Referencia'),
        'Nombre' => $texto('Nombre'),
        'Enlace' => $texto('Enlace'),
        'EAN13' => $texto('EAN13'),
        'Resumen' => $texto('Resumen'),
        'PrecioSinImpuestos' => $numero('PrecioSinImpuestos', 'El precio sin IVA', true),
        'PrecioMayorista' => $numero('PrecioMayorista', 'El precio mayorista', false),
        'Peso' => $numero('Peso', 'El peso', false),
        'URLImagen' => $texto('URLImagen'),
        'IDFiscal' => (int) ($post['IDFiscal'] ?? -1),
        'IDMarca' => ($post['IDMarca'] ?? '') === '' ? null : (int) $post['IDMarca'],
    ];

    if ($datos['Nombre'] === '') {
        $errores[] = "El nombre es obligatorio.";
    }
    if ($datos['EAN13'] !== '' && !preg_match('/^\d{13}$/', $datos['EAN13'])) {
        $errores[] = "El EAN-13 tiene que tener 13 cifras.";
    }
    foreach (['Enlace' => 'El enlace', 'URLImagen' => 'La URL de la imagen'] as $campo => $nombre) {
        if ($datos[$campo] !== '' && !preg_match('#^https?://#i', $datos[$campo])) {
            $errores[] = "$nombre tiene que empezar por http:// o https://.";
        }
    }

    // Las categorías llegan como casillas marcadas y se guardan como "3,5".
    $ids = array_filter((array) ($post['categorias'] ?? []), 'ctype_digit');
    $datos['IDCategoria'] = implode(',', array_unique($ids));

    $porcentaje = $productoModel->porcentaje_impuesto($datos['IDFiscal']);
    if ($porcentaje === null) {
        $errores[] = "Elige un tipo de IVA.";
    }
    $datos['PrecioConImpuestos'] = ($datos['PrecioSinImpuestos'] !== null && $porcentaje !== null)
        ? round($datos['PrecioSinImpuestos'] * (1 + $porcentaje / 100), 2)
        : null;

    return [$datos, $errores];
}

// Solo por POST (desde el botón de la lista, con su token): un enlace no puede borrar.
function eliminar()
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        require_once("model/productos_model.php");
        $productoModel = new Productos_model();
        $_SESSION['message'] = $productoModel->eliminar_producto($_POST["IDProducto"] ?? '')
            ? "Producto borrado correctamente"
            : "Error al borrar el producto";
    }
    header("Location: index.php?controlador=productos&action=home");
    exit();
}
