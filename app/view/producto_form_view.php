<?php
require_once("menu.php");

$esEdicion = $IDProducto !== null;
$accion = $esEdicion ? "editar&IDProducto=" . (int) $IDProducto : "insertar";
$valor = fn ($campo) => e($producto[$campo] ?? '');
$categoriasMarcadas = array_map('strval', (array) ($producto['categorias'] ?? []));
?>

<div class="container my-5" style="max-width: 800px;">
    <h2 class="text-center mb-4"><?= $esEdicion ? 'Editar producto #' . (int) $IDProducto : 'Nuevo producto' ?></h2>

    <?php if ($errores): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errores as $error): ?>
                    <li><?= e($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" action="index.php?controlador=productos&action=<?= e($accion) ?>">
        <?= campo_csrf() ?>

        <div class="row g-3">
            <div class="col-md-8">
                <label for="Nombre" class="form-label">Nombre *</label>
                <input type="text" class="form-control" id="Nombre" name="Nombre" value="<?= $valor('Nombre') ?>" required maxlength="512">
            </div>
            <div class="col-md-4">
                <label for="Referencia" class="form-label">Referencia</label>
                <input type="text" class="form-control" id="Referencia" name="Referencia" value="<?= $valor('Referencia') ?>" maxlength="50">
            </div>

            <div class="col-12">
                <label for="Resumen" class="form-label">Resumen</label>
                <textarea class="form-control" id="Resumen" name="Resumen" rows="2" maxlength="512"><?= $valor('Resumen') ?></textarea>
            </div>

            <div class="col-md-6">
                <label for="IDMarca" class="form-label">Marca</label>
                <select class="form-select" id="IDMarca" name="IDMarca">
                    <option value="">Sin marca</option>
                    <?php foreach ($marcas as $marca): ?>
                        <option value="<?= (int) $marca['IDMarca'] ?>" <?= (string) ($producto['IDMarca'] ?? '') === (string) $marca['IDMarca'] ? 'selected' : '' ?>>
                            <?= e($marca['NombreMarca']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label for="EAN13" class="form-label">EAN-13</label>
                <input type="text" class="form-control" id="EAN13" name="EAN13" value="<?= $valor('EAN13') ?>" pattern="\d{13}" inputmode="numeric" title="13 cifras">
            </div>

            <div class="col-12">
                <span class="form-label d-block">Categorías</span>
                <div class="d-flex flex-wrap gap-3">
                    <?php foreach ($categorias as $categoria): $id = (string) $categoria['IDCategoria']; ?>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="categorias[]" id="cat<?= (int) $id ?>" value="<?= (int) $id ?>"
                                <?= in_array($id, $categoriasMarcadas, true) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="cat<?= (int) $id ?>"><?= e($categoria['NombreCategoria']) ?></label>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="col-md-4">
                <label for="PrecioSinImpuestos" class="form-label">Precio sin IVA (€) *</label>
                <input type="number" step="0.01" min="0" class="form-control" id="PrecioSinImpuestos" name="PrecioSinImpuestos" value="<?= $valor('PrecioSinImpuestos') ?>" required>
            </div>
            <div class="col-md-4">
                <label for="IDFiscal" class="form-label">IVA *</label>
                <select class="form-select" id="IDFiscal" name="IDFiscal" required>
                    <?php foreach ($impuestos as $impuesto): ?>
                        <option value="<?= (int) $impuesto['IDImpuesto'] ?>" <?= (string) ($producto['IDFiscal'] ?? '1') === (string) $impuesto['IDImpuesto'] ? 'selected' : '' ?>>
                            <?= e($impuesto['TipoImpuesto']) ?> (<?= e((float) $impuesto['PorcentajeImpuesto']) ?> %)
                        </option>
                    <?php endforeach; ?>
                </select>
                <div class="form-text">El precio con IVA se calcula solo.</div>
            </div>
            <div class="col-md-4">
                <label for="PrecioMayorista" class="form-label">Precio mayorista (€)</label>
                <input type="number" step="0.01" min="0" class="form-control" id="PrecioMayorista" name="PrecioMayorista" value="<?= $valor('PrecioMayorista') ?>">
            </div>

            <div class="col-md-4">
                <label for="Peso" class="form-label">Peso (kg)</label>
                <input type="number" step="0.001" min="0" class="form-control" id="Peso" name="Peso" value="<?= $valor('Peso') ?>">
            </div>
            <div class="col-md-8">
                <label for="Enlace" class="form-label">Enlace a la ficha del producto</label>
                <input type="url" class="form-control" id="Enlace" name="Enlace" value="<?= $valor('Enlace') ?>" placeholder="https://">
            </div>
            <div class="col-12">
                <label for="URLImagen" class="form-label">URL de la imagen</label>
                <input type="url" class="form-control" id="URLImagen" name="URLImagen" value="<?= $valor('URLImagen') ?>" placeholder="https://">
            </div>
        </div>

        <div class="text-center mt-4">
            <button type="submit" class="btn btn-success">
                <i class="bi bi-check-circle"></i> Guardar
            </button>
            <a href="index.php?controlador=productos&action=home" class="btn btn-secondary ms-2">
                <i class="bi bi-arrow-left-circle"></i> Cancelar
            </a>
        </div>
    </form>
</div>
