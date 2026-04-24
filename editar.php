<?php
require_once 'config.php';
$conn = conectar();

$id = intval($_GET['id'] ?? 0);
if (!$id) {
    header("Location: index.php");
    exit;
}

$error = '';

// Guardar edición
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre    = trim($_POST['nombre'] ?? '');
    $precio    = trim($_POST['precio'] ?? '');
    $stock     = trim($_POST['stock'] ?? '');
    $categoria = trim($_POST['categoria'] ?? '');

    if (!$nombre || !$precio || !$stock || !$categoria) {
        $error = 'Por favor completa todos los campos.';
    } elseif (!is_numeric($precio) || $precio < 0) {
        $error = 'El precio debe ser un número válido.';
    } elseif (!is_numeric($stock) || $stock < 0) {
        $error = 'El stock debe ser un número entero válido.';
    } else {
        $precioF = floatval($precio);
        $stockI  = intval($stock);
        $stmt = $conn->prepare("UPDATE productos SET nombre=?, precio=?, stock=?, categoria=? WHERE id=?");
        $stmt->bind_param("sdisi", $nombre, $precioF, $stockI, $categoria, $id);
        if ($stmt->execute()) {
            $stmt->close();
            $conn->close();
            header("Location: index.php?msg=editado");
            exit;
        } else {
            $error = 'Error al actualizar: ' . $stmt->error;
        }
        $stmt->close();
    }
}

// Cargar datos actuales del producto
$stmt = $conn->prepare("SELECT * FROM productos WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$producto = $result->fetch_assoc();
$stmt->close();

if (!$producto) {
    $conn->close();
    header("Location: index.php");
    exit;
}

$categorias = ['Granos', 'Lácteos', 'Bebidas', 'Carnes', 'Verduras', 'Frutas', 'Limpieza', 'Otros'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Producto</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container-card">
    <h1>Editar Productos</h1>

    <?php if ($error): ?>
        <div class="alert alert-error">⚠️ <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="editar.php?id=<?= $id ?>">

        <div class="form-group">
            <label for="nombre">Nombre del Producto</label>
            <input type="text" id="nombre" name="nombre"
                   value="<?= htmlspecialchars($_POST['nombre'] ?? $producto['nombre']) ?>">
        </div>

        <div class="form-group">
            <label for="precio">Precio</label>
            <input type="number" id="precio" name="precio" step="0.01" min="0"
                   value="<?= htmlspecialchars($_POST['precio'] ?? $producto['precio']) ?>">
        </div>

        <div class="form-group">
            <label for="stock">Stock</label>
            <input type="number" id="stock" name="stock" min="0"
                   value="<?= htmlspecialchars($_POST['stock'] ?? $producto['stock']) ?>">
        </div>

        <div class="form-group">
            <label for="categoria">Categoría</label>
            <select id="categoria" name="categoria">
                <option value="">Seleccione una Categoría</option>
                <?php
                $catActual = $_POST['categoria'] ?? $producto['categoria'];
                foreach ($categorias as $cat): ?>
                    <option value="<?= $cat ?>" <?= ($catActual === $cat) ? 'selected' : '' ?>>
                        <?= $cat ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Editar</button>
            <a href="index.php" class="btn btn-secondary">Volver</a>
        </div>

    </form>
</div>
</body>
</html>
<?php $conn->close(); ?>
