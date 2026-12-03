<?php
// Expects: $datos (array), $esNuevo (bool), $errores (array), $publicadores (array)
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
        <label class="form-label">ID del título</label>
        <input type="text" name="id_titulo" class="form-control" maxlength="6"
               value="<?= htmlspecialchars($datos['id_titulo'] ?? '') ?>"
               <?= $esNuevo ? 'required' : 'readonly' ?>>
    </div>

    <div class="mb-3">
        <label class="form-label">Título</label>
        <input type="text" name="titulo" class="form-control" maxlength="60" required
               value="<?= htmlspecialchars($datos['titulo'] ?? '') ?>">
    </div>

    <div class="mb-3">
        <label class="form-label">Tipo</label>
        <input type="text" name="tipo" class="form-control" maxlength="15" required
               value="<?= htmlspecialchars($datos['tipo'] ?? '') ?>">
    </div>

    <div class="mb-3">
        <label class="form-label">Editorial</label>
        <select name="id_pub" class="form-select" required>
            <option value="">-- Selecciona una editorial --</option>
            <?php foreach ($publicadores as $p): ?>
                <option value="<?= htmlspecialchars($p['id_pub']) ?>"
                    <?= ($datos['id_pub'] ?? '') === $p['id_pub'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($p['nombre_pub']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="row">
        <div class="col-md-4 mb-3">
            <label class="form-label">Precio</label>
            <input type="number" name="precio" class="form-control" step="0.01" min="0"
                   value="<?= htmlspecialchars($datos['precio'] ?? '') ?>">
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label">Avance</label>
            <input type="number" name="avance" class="form-control" step="0.01" min="0"
                   value="<?= htmlspecialchars($datos['avance'] ?? '') ?>">
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label">Total de ventas</label>
            <input type="number" name="total_ventas" class="form-control" step="1" min="0"
                   value="<?= htmlspecialchars($datos['total_ventas'] ?? '') ?>">
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label">Notas</label>
        <textarea name="notas" class="form-control" rows="3" maxlength="255"><?= htmlspecialchars($datos['notas'] ?? '') ?></textarea>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Fecha de publicación</label>
            <input type="date" name="fecha_pub" class="form-control" required
                   value="<?= htmlspecialchars(substr($datos['fecha_pub'] ?? '', 0, 10)) ?>">
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Contrato</label>
            <select name="contrato" class="form-select" required>
                <option value="">-- Selecciona --</option>
                <option value="1" <?= ($datos['contrato'] ?? '') === '1' ? 'selected' : '' ?>>Sí</option>
                <option value="0" <?= ($datos['contrato'] ?? '') === '0' ? 'selected' : '' ?>>No</option>
            </select>
        </div>
    </div>

    <button type="submit" class="btn btn-primary">Guardar</button>
    <a href="index.php" class="btn btn-secondary">Cancelar</a>
</form>