<?php
// Expects: $datos (array), $esNuevo (bool), $errores (array)
$campos = [
    'nombre_tienda' => ['Nombre', 40],
    'direcc_tienda' => ['Dirección', 40],
    'ciudad'        => ['Ciudad', 15],
    'estado'        => ['Estado', 2],
    'pais'          => ['País', 3],
    'cod_postal'    => ['Código postal', 5],
    'terminos'      => ['Términos', 6],
];
?>
<?php if (!empty($errores)): ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach ($errores as $e): ?>
                <li><?= htmlspecialchars($e) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="POST">
    <div class="mb-3">
        <label class="form-label">ID de la tienda</label>
        <input type="text" name="id_tienda" class="form-control" maxlength="4"
               value="<?= htmlspecialchars($datos['id_tienda'] ?? '') ?>"
               <?= $esNuevo ? 'required' : 'readonly' ?>>
    </div>

    <?php foreach ($campos as $name => [$label, $max]): ?>
        <div class="mb-3">
            <label class="form-label"><?= $label ?></label>
            <input type="text" name="<?= $name ?>" class="form-control" maxlength="<?= $max ?>"
                   value="<?= htmlspecialchars($datos[$name] ?? '') ?>"
                   <?= $name === 'nombre_tienda' ? 'required' : '' ?>>
        </div>
    <?php endforeach; ?>

    <button type="submit" class="btn btn-primary">Guardar</button>
    <a href="index.php" class="btn btn-secondary">Cancelar</a>
</form>