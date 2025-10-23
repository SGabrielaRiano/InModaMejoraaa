<?php

session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

require_once "../config/conexion.php";
include "../includes/header.php";
include "../includes/sidebar.php";

// Consulta: productos con nombre de categoría y proveedor
$sql = "SELECT p.*, c.nombre AS categoria_nombre, prov.nombre AS proveedor_nombre
        FROM productos p
        LEFT JOIN categorias c ON p.categoria_id = c.id
        LEFT JOIN proveedores prov ON p.proveedor_id = prov.id
        ORDER BY p.id DESC";

$res = $mysqli->query($sql);
?>

<main class="main-content">
    <div class="main-header">
        <h1>📦 Gestión de Productos</h1>
        <a href="agregar_producto.php" class="btn-add">+ Agregar Producto</a>
    </div>

    <div class="data-table-container">
        <?php if ($res && $res->num_rows > 0): ?>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Categoría</th>
                        <th>Proveedor</th>
                        <th>Precio</th>
                        <th>Cantidad</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($row = $res->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= htmlspecialchars($row['nombre']) ?></td>
                        <td><?= htmlspecialchars($row['categoria_nombre'] ?? 'Sin categoría') ?></td>
                        <td><?= htmlspecialchars($row['proveedor_nombre'] ?? 'Sin proveedor') ?></td>
                        <td>$<?= number_format($row['precio'], 0, ',', '.') ?></td>
                        <td><?= $row['cantidad'] ?></td>
                        <td class="acciones">
                            <a href="editar_producto.php?id=<?= $row['id'] ?>" class="btn-edit">✏️ Editar</a>
                            <a href="eliminar_producto.php?id=<?= $row['id'] ?>" class="btn-delete" onclick="return confirm('¿Seguro que deseas eliminar este producto?');">🗑️ Eliminar</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="no-data">No hay productos registrados.</p>
        <?php endif; ?>
    </div>
</main>

<style>
.main-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.btn-add {
    background-color: var(--color-primary-blue);
    color: white;
    padding: 10px 16px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 500;
    transition: background-color 0.3s ease;
}

.btn-add:hover {
    background-color: #0066cc;
}

.data-table-container {
    background: var(--color-white);
    border-radius: 10px;
    padding: 20px;
    margin-top: 20px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.08);
}

.data-table {
    width: 100%;
    border-collapse: collapse;
    text-align: left;
}

.data-table th {
    background: var(--color-primary-blue);
    color: #fff;
    padding: 12px;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.9em;
}

.data-table td {
    padding: 10px 12px;
    border-bottom: 1px solid #eee;
}

.data-table tr:hover {
    background: #f9fbff;
}

.acciones {
    display: flex;
    gap: 10px;
}

.btn-edit, .btn-delete {
    text-decoration: none;
    font-weight: 600;
    border-radius: 6px;
    padding: 6px 10px;
    transition: 0.3s;
}

.btn-edit {
    background-color: #e8f3ff;
    color: var(--color-primary-blue);
}

.btn-edit:hover {
    background-color: #cfe4ff;
}

.btn-delete {
    background-color: #ffeaea;
    color: #cc0000;
}

.btn-delete:hover {
    background-color: #ffcccc;
}

.no-data {
    text-align: center;
    color: var(--color-light-grey-text);
    font-style: italic;
    padding: 20px 0;
}
</style>

<?php include "../includes/footer.php"; ?>
