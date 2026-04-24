<?php
require_once 'config.php';

$productos  = [];
$buscado    = false;
$desde      = $_GET['desde'] ?? '';
$hasta      = $_GET['hasta'] ?? '';

if (isset($_GET['buscar']) && $desde && $hasta) {
    $buscado = true;
    $conn = conectar();

    // Exportar CSV
    if (isset($_GET['exportar'])) {
        $stmt = $conn->prepare("SELECT * FROM productos WHERE fecha BETWEEN ? AND ? ORDER BY fecha ASC");
        $stmt->bind_param("ss", $desde, $hasta);
        $stmt->execute();
        $res = $stmt->get_result();

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="reporte_' . $desde . '_' . $hasta . '.csv"');
        $out = fopen('php://output', 'w');
        fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF)); // UTF-8 BOM para Excel
        fputcsv($out, ['ID', 'Nombre', 'Precio', 'Stock', 'Categoría', 'Fecha']);
        while ($row = $res->fetch_assoc()) {
            fputcsv($out, [
                $row['id'],
                $row['nombre'],
                'S/. ' . number_format($row['precio'], 2),
                $row['stock'],
                $row['categoria'],
                $row['fecha']
            ]);
        }
        fclose($out);
        $stmt->close();
        $conn->close();
        exit;
    }

    // Consulta normal
    $stmt = $conn->prepare("SELECT * FROM productos WHERE fecha BETWEEN ? AND ? ORDER BY fecha ASC");
    $stmt->bind_param("ss", $desde, $hasta);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $productos[] = $row;
    }
    $stmt->close();
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte de Productos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container-card">
    <h1>Reporte de Productos</h1>

    <!-- Filtro de fechas -->
    <form method="GET" action="reporte.php">
        <div class="date-filter">
            <div class="form-group">
                <label for="desde">Desde</label>
                <input type="date" id="desde" name="desde" value="<?= htmlspecialchars($desde) ?>">
            </div>
            <div class="form-group">
                <label for="hasta">Hasta</label>
                <input type="date" id="hasta" name="hasta" value="<?= htmlspecialchars($hasta) ?>">
            </div>
            <button type="submit" name="buscar" class="btn btn-primary">Buscar</button>
            <a href="index.php" class="btn btn-secondary">Volver</a>
        </div>
    </form>

    <?php if ($buscado): ?>

        <!-- Botón exportar CSV -->
        <?php if (count($productos) > 0): ?>
        <div class="export-bar">
            <a href="reporte.php?buscar=1&desde=<?= urlencode($desde) ?>&hasta=<?= urlencode($hasta) ?>&exportar=1"
               class="btn btn-export">Exportar CSV</a>
        </div>
        <?php endif; ?>

        <!-- Tabla resultados -->
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Precio</th>
                    <th>Stock</th>
                    <th>Categoría</th>
                    <th>Fecha</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($productos) > 0): ?>
                    <?php foreach ($productos as $p): ?>
                    <tr>
                        <td><?= $p['id'] ?></td>
                        <td><?= htmlspecialchars($p['nombre']) ?></td>
                        <td>S/. <?= number_format($p['precio'], 2) ?></td>
                        <td><?= $p['stock'] ?></td>
                        <td><?= htmlspecialchars($p['categoria']) ?></td>
                        <td><?= $p['fecha'] ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="6" class="empty-msg">No se encontraron productos en ese rango de fechas.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>

    <?php endif; ?>
</div>
</body>
</html>
