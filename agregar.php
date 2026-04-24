<?php
require_once 'config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conn = conectar();

    $nombre    = trim($_POST['nombre'] ?? '');
    $precio    = trim($_POST['precio'] ?? '');
    $stock     = trim($_POST['stock'] ?? '');
    $categoria = trim($_POST['categoria'] ?? '');
    $fecha     = date('Y-m-d'); // Fecha actual automática

    if (!$nombre || !$precio || !$stock || !$categoria) {
        $error = 'Por favor completa todos los campos.';
    } elseif (!is_numeric($precio) || $precio < 0) {
        $error = 'El precio debe ser un número válido.';
    } elseif (!is_numeric($stock) || $stock < 0) {
        $error = 'El stock debe ser un número entero válido.';
    } else {
        $stmt = $conn->prepare("INSERT INTO productos (nombre, precio, stock, categoria, fecha) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sdisd", $nombre, $precio, $stock, $categoria, $fecha);

        // Corrección de tipos
        $precioF = floatval($precio);
        $stockI  = intval($stock);
        $stmt = $conn->prepare("INSERT INTO productos (nombre, precio, stock, categoria, fecha) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sdiss", $nombre, $precioF, $stockI, $categoria, $fecha);

        if ($stmt->execute()) {
            $conn->close();
            header("Location: index.php?msg=agregado");
            exit;
        } else {
            $error = 'Error al guardar: ' . $stmt->error;
        }
        $stmt->close();
        $conn->close();
    }
}

$categorias = ['Granos', 'Lácteos', 'Bebidas', 'Carnes', 'Verduras', 'Frutas', 'Limpieza', 'Otros'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar Producto</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container-card">
    <h1>Agregar Productos</h1>

    <?php if ($error): ?>
        <div class="alert alert-error">⚠️ <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="agregar.php">

        <div class="form-group">
            <label for="nombre">Nombre del Producto</label>
            <input type="text" id="nombre" name="nombre"
                   value="<?= htmlspecialchars($_POST['nombre'] ?? '') ?>"
                   placeholder="Ej: Arroz Extra">
        </div>

        <div class="form-group">
            <label for="precio">Precio</label>
            <input type="number" id="precio" name="precio" step="0.01" min="0"
                   value="<?= htmlspecialchars($_POST['precio'] ?? '') ?>"
                   placeholder="Ej: 4.50">
        </div>

        <div class="form-group">
            <label for="stock">Stock</label>
            <input type="number" id="stock" name="stock" min="0"
                   value="<?= htmlspecialchars($_POST['stock'] ?? '') ?>"
                   placeholder="Ej: 30">
        </div>

        <div class="form-group">
            <label for="categoria">Categoría</label>
            <select id="categoria" name="categoria">
                <option value="">Seleccione una Categoría</option>
                <?php foreach ($categorias as $cat): ?>
                    <option value="<?= $cat ?>"
                        <?= (($_POST['categoria'] ?? '') === $cat) ? 'selected' : '' ?>>
                        <?= $cat ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Guardar</button>
            <a href="index.php" class="btn btn-secondary">Volver</a>
        </div>

    </form>
</div>
</body>
</html>
