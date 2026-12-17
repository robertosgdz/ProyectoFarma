<?php
require_once("menu.php");

$precio = fn ($valor) => $valor === null ? '-' : number_format((float) $valor, 2, ',', '.') . ' €';
?>

<!-- Barra de búsqueda: los campos ocultos mantienen el controlador al enviar -->
<div class="container my-4">
    <form class="d-flex" action="index.php" method="GET">
        <input type="hidden" name="controlador" value="productos">
        <input type="hidden" name="action" value="home">
        <select class="form-control me-2" name="search_type" aria-label="Buscar por">
            <option value="producto" <?= $tipoBusqueda === 'producto' ? 'selected' : '' ?>>Buscar por producto</option>
            <option value="marca" <?= $tipoBusqueda === 'marca' ? 'selected' : '' ?>>Buscar por marca</option>
            <option value="categoria" <?= $tipoBusqueda === 'categoria' ? 'selected' : '' ?>>Buscar por categoría</option>
        </select>
        <input class="form-control me-2" type="search" placeholder="Nombre, referencia o EAN" aria-label="Buscar" name="search" value="<?= e($busqueda) ?>">
        <button class="btn btn-outline-success" type="submit"><i class="bi bi-search"></i> Buscar</button>
    </form>
    <?php if ($busqueda !== ''): ?>
        <p class="mt-2 mb-0 text-muted">
            <?= count($productos) ?> resultado<?= count($productos) === 1 ? '' : 's' ?> para «<?= e($busqueda) ?>».
            <a href="index.php?controlador=productos&action=home">Ver todos</a>
        </p>
    <?php endif; ?>
</div>

<!-- Mensaje tras crear, editar o borrar -->
<?php if (isset($_SESSION['message'])): ?>
    <div class="container">
        <div class="alert alert-info"><?= e($_SESSION['message']) ?></div>
    </div>
    <?php unset($_SESSION['message']); ?>
<?php endif; ?>

<!-- Tabla de productos -->
<div class="table-responsive">
<table class="table table-bordered table-responsive w-100">
    <thead class="table-light">
        <tr>
            <th>ID</th>
            <th>Referencia</th>
            <th>Nombre</th>
            <th>Marca</th>
            <th>Categorías</th>
            <th>EAN13</th>
            <th>Resumen</th>
            <th>Precio sin IVA</th>
            <th>IVA</th>
            <th>Precio con IVA</th>
            <th>Precio mayorista</th>
            <th>Peso</th>
            <th>Imagen</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
    <?php if (!$productos): ?>
        <tr><td colspan="14" class="text-center">No hay productos que mostrar.</td></tr>
    <?php endif; ?>
    <?php foreach ($productos as $item) : ?>
        <tr>
            <td><?= (int) $item['IDProducto'] ?></td>
            <td><?= e($item['Referencia']) ?></td>
            <td>
                <?= e($item['Nombre']) ?>
                <?php if (!empty($item['Enlace'])): ?>
                    <a href="<?= e($item['Enlace']) ?>" target="_blank" rel="noopener" title="Ver ficha"><i class="bi bi-box-arrow-up-right"></i></a>
                <?php endif; ?>
            </td>
            <td><?= e($item['NombreMarca'] ?? '-') ?></td>
            <td><?= e($item['categorias'] ?? '-') ?></td>
            <td><?= e($item['EAN13']) ?></td>
            <td class="resumen" title="<?= e($item['Resumen']) ?>"><?= e($item['Resumen']) ?></td>
            <td><?= $precio($item['PrecioSinImpuestos']) ?></td>
            <td><?= $item['PorcentajeImpuesto'] === null ? '-' : e((float) $item['PorcentajeImpuesto']) . ' %' ?></td>
            <td><?= $precio($item['PrecioConImpuestos']) ?></td>
            <td><?= $precio($item['PrecioMayorista']) ?></td>
            <td><?= $item['Peso'] === null ? '-' : e($item['Peso']) . ' kg' ?></td>
            <td class="text-center">
                <?php if (!empty($item['URLImagen'])): ?>
                    <img src="<?= e($item['URLImagen']) ?>" alt="<?= e($item['Nombre']) ?>" width="50">
                <?php else: ?>
                    <i class="bi bi-capsule fs-3 text-secondary" title="Sin imagen"></i>
                <?php endif; ?>
            </td>
            <td class="text-nowrap">
                <a href="index.php?controlador=productos&action=editar&IDProducto=<?= (int) $item['IDProducto'] ?>" class="btn btn-sm btn-warning" title="Editar">
                    <i class="bi bi-pencil-square"></i>
                </a>
                <form action="index.php?controlador=productos&action=eliminar" method="POST" style="display: inline;"
                      onsubmit="return confirm('¿Seguro que quieres borrar este producto?');">
                    <?= campo_csrf() ?>
                    <input type="hidden" name="IDProducto" value="<?= (int) $item['IDProducto'] ?>">
                    <button class="btn btn-sm btn-danger" type="submit" title="Eliminar">
                        <i class="bi bi-trash"></i>
                    </button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
