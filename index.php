<?php
require_once 'config.php';
$conn = conectar();

// Eliminar producto
if (isset($_GET['eliminar'])) {
    $id = intval($_GET['eliminar']);
    $conn->query("DELETE FROM productos WHERE id = $id");
    header("Location: index.php?msg=eliminado");
    exit;
}

// Obtener todos los productos
$result = $conn->query("SELECT * FROM productos ORDER BY id ASC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Inventario de Productos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container-wrapper">

    <!-- Avatar logo -->
    <div class="logo-avatar">📦</div>

    <div class="container-main">
        <h1>Sistema de Inventario de Productos</h1>

        <?php if (isset($_GET['msg'])): ?>
            <?php if ($_GET['msg'] === 'agregado'): ?>
                <div class="alert alert-success">✅ Producto agregado correctamente.</div>
            <?php elseif ($_GET['msg'] === 'editado'): ?>
                <div class="alert alert-success">✅ Producto actualizado correctamente.</div>
            <?php elseif ($_GET['msg'] === 'eliminado'): ?>
                <div class="alert alert-success">🗑️ Producto eliminado correctamente.</div>
            <?php endif; ?>
        <?php endif; ?>

        <!-- Barra de acciones -->
        <div class="action-bar">
            <a href="agregar.php" class="btn btn-primary">+ Agregar Producto</a>
            <a href="reporte.php" class="btn btn-secondary">Reporte por Fecha</a>
        </div>

        <!-- Tabla de productos -->
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Precio</th>
                    <th>Stock</th>
                    <th>Categoría</th>
                    <th>Fecha</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= htmlspecialchars($row['nombre']) ?></td>
                        <td>S/. <?= number_format($row['precio'], 2) ?></td>
                        <td><?= $row['stock'] ?></td>
                        <td><?= htmlspecialchars($row['categoria']) ?></td>
                        <td><?= $row['fecha'] ?></td>
                        <td>
                            <div class="td-actions">
                                <a href="editar.php?id=<?= $row['id'] ?>" class="btn btn-success">Editar</a>
                                <a href="index.php?eliminar=<?= $row['id'] ?>"
                                   class="btn btn-danger"
                                   onclick="return confirm('¿Seguro que deseas eliminar este producto?')">Eliminar</a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="7" class="empty-msg">No hay productos registrados.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
<?php $conn->close(); ?>
