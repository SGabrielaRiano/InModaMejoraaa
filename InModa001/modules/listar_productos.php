<?php

session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

require_once "../config/conexion.php";
include "../includes/header.php";
include "../includes/sidebar.php";

// Consultar productos
$query = "
    SELECT p.id, p.nombre, p.referencia, c.nombre AS categoria, pr.nombre AS proveedor,
           p.precio, p.cantidad, p.descripcion
    FROM productos p
    LEFT JOIN categorias c ON p.categoria_id = c.id
    LEFT JOIN proveedores pr ON p.proveedor_id = pr.id
    ORDER BY p.id DESC
";
$result = $mysqli->query($query);
?>

<main class="main-content">
    <div class="main-header">
        <h1><i class="fa-solid fa-table"></i> Lista de Productos</h1>
        <a href="agregar_producto.php" class="btn-add"><i class="fa-solid fa-plus"></i> Nuevo producto</a>
    </div>

    <div class="search-box">
        <input type="text" id="search" placeholder="🔍 Buscar producto...">
    </div>

    <div class="table-container">
        <table id="productosTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Referencia</th>
                    <th>Categoría</th>
                    <th>Proveedor</th>
                    <th>Precio</th>
                    <th>Cantidad</th>
                    <th>Descripción</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= htmlspecialchars($row['nombre']) ?></td>
                            <td><?= htmlspecialchars($row['referencia']) ?></td>
                            <td><?= htmlspecialchars($row['categoria'] ?? '—') ?></td>
                            <td><?= htmlspecialchars($row['proveedor'] ?? '—') ?></td>
                            <td>$<?= number_format($row['precio'], 2) ?></td>
                            <td><?= $row['cantidad'] ?></td>
                            <td><?= htmlspecialchars($row['descripcion']) ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="no-data">No hay productos registrados.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

<style>
.main-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.main-header h1 {
    font-size: 1.6rem;
    font-weight: 700;
    color: var(--color-text-black);
}

.btn-add {
    background-color: var(--color-primary-blue);
    color: white;
    padding: 10px 16px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    transition: background-color 0.3s ease, transform 0.2s ease;
}

.btn-add:hover {
    background-color: #006edc;
    transform: scale(1.05);
}

.search-box {
    text-align: right;
    margin-bottom: 15px;
}

.search-box input {
    padding: 8px 12px;
    border: 1px solid var(--color-secondary-grey);
    border-radius: 8px;
    width: 260px;
    font-size: 14px;
}

.table-container {
    background: var(--color-white);
    border-radius: 12px;
    padding: 15px;
    box-shadow: 0 3px 8px rgba(0,0,0,0.08);
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    font-size: 15px;
}

thead {
    background-color: var(--color-primary-blue);
    color: white;
}

thead th {
    padding: 10px;
    text-align: left;
}

tbody tr {
    border-bottom: 1px solid #e6e6e6;
    transition: background-color 0.2s ease;
}

tbody tr:hover {
    background-color: #f9fbff;
}

tbody td {
    padding: 10px;
}

.no-data {
    text-align: center;
    font-style: italic;
    color: #888;
}

@media (max-width: 768px) {
    .table-container {
        padding: 10px;
    }
    thead th, tbody td {
        font-size: 13px;
        padding: 8px;
    }
}
</style>

<script>
// Filtro de búsqueda en tiempo real
document.getElementById('search').addEventListener('keyup', function() {
    const term = this.value.toLowerCase();
    const rows = document.querySelectorAll('#productosTable tbody tr');
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(term) ? '' : 'none';
    });
});
</script>

<?php include "../includes/footer.php"; ?>
