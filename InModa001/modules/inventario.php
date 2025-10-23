<?php

session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

require_once "../config/conexion.php";
include "../includes/header.php";
include "../includes/sidebar.php";

// Obtener movimientos recientes de inventario
$query = "
    SELECT 
        i.id, 
        i.fecha_movimiento, 
        i.movimiento, 
        i.cantidad, 
        p.nombre AS producto
    FROM inventario i
    LEFT JOIN productos p ON i.producto_id = p.id
    ORDER BY i.fecha_movimiento DESC
    LIMIT 300
";
$result = $mysqli->query($query);
?>
<main class="main-content">
    <div class="main-header">
        <h1>📦 Movimientos de Inventario</h1>
        <div class="actions">
            <input type="text" id="filtroInventario" placeholder="🔍 Buscar producto o movimiento...">
            <a href="../index.php" class="btn-update">⬅️ Volver al Panel</a>
        </div>
    </div>

    <div class="data-table-container">
        <table class="data-table" id="tablaInventario">
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Producto</th>
                    <th>Movimiento</th>
                    <th>Cantidad</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['fecha_movimiento']) ?></td>
                            <td><?= htmlspecialchars($row['producto']) ?></td>
                            <td class="<?= strtolower($row['movimiento']) === 'entrada' ? 'entrada' : 'salida' ?>">
                                <?= htmlspecialchars($row['movimiento']) ?>
                            </td>
                            <td><?= htmlspecialchars($row['cantidad']) ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="4" style="text-align:center;">No hay movimientos registrados.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

<!-- Script de filtrado de tabla -->
<script>
document.getElementById('filtroInventario').addEventListener('keyup', function() {
    const filtro = this.value.toLowerCase();
    const filas = document.querySelectorAll('#tablaInventario tbody tr');
    filas.forEach(fila => {
        const textoFila = fila.textContent.toLowerCase();
        fila.style.display = textoFila.includes(filtro) ? '' : 'none';
    });
});
</script>

<!-- Estilos internos adicionales -->
<style>
    .actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 10px;
    }

    #filtroInventario {
        padding: 8px 12px;
        border: 1px solid var(--color-secondary-grey);
        border-radius: 8px;
        outline: none;
        width: 250px;
        transition: 0.3s;
    }
    #filtroInventario:focus {
        border-color: var(--color-primary-blue);
        box-shadow: 0 0 4px rgba(0,123,255,0.4);
    }

    .entrada {
        color: green;
        font-weight: bold;
    }
    .salida {
        color: var(--color-red);
        font-weight: bold;
    }
</style>

<?php include "../includes/footer.php"; ?>
