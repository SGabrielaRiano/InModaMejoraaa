<?php
// modules/reportes.php

session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

require_once "../config/conexion.php";
include "../includes/header.php";
include "../includes/sidebar.php";

/* ==========================
   📊 CONSULTA DE VENTAS (7 días)
   ========================== */
$totalSemana = 0;
try {
    $stmt = $mysqli->prepare("
        SELECT IFNULL(SUM(total), 0) AS total
        FROM ventas
        WHERE fecha >= DATE_SUB(NOW(), INTERVAL 7 DAY)
    ");
    $stmt->execute();
    $stmt->bind_result($totalSemana);
    $stmt->fetch();
    $stmt->close();
} catch (Exception $e) {
    $totalSemana = 0;
}

/* ==========================
   📆 DETALLE DE VENTAS POR DÍA
   ========================== */
$ventasDetalle = [];
try {
    $stmt = $mysqli->prepare("
        SELECT DATE(fecha) AS fecha, IFNULL(SUM(total), 0) AS total
        FROM ventas
        WHERE fecha >= DATE_SUB(NOW(), INTERVAL 7 DAY)
        GROUP BY DATE(fecha)
        ORDER BY DATE(fecha)
    ");
    $stmt->execute();
    $res = $stmt->get_result();
    while ($row = $res->fetch_assoc()) {
        $ventasDetalle[] = $row;
    }
    $stmt->close();
} catch (Exception $e) {
    $ventasDetalle = [];
}

/* ==========================
   🏆 PRODUCTOS MÁS VENDIDOS (30 días)
   ========================== */
$productosTop = [];
try {
    $stmt = $mysqli->prepare("
        SELECT p.nombre, SUM(vd.cantidad) AS vendidos
        FROM venta_detalle vd
        INNER JOIN productos p ON vd.producto_id = p.id
        INNER JOIN ventas v ON vd.venta_id = v.id
        WHERE v.fecha >= DATE_SUB(NOW(), INTERVAL 30 DAY)
        GROUP BY p.id
        ORDER BY vendidos DESC
        LIMIT 5
    ");
    $stmt->execute();
    $res = $stmt->get_result();
    while ($row = $res->fetch_assoc()) {
        $productosTop[] = $row;
    }
    $stmt->close();
} catch (Exception $e) {
    $productosTop = [];
}
?>

<main class="main-content" style="padding: 25px; background: #f8f9fc; min-height: 100vh;">
    <div class="main-header" style="display:flex;justify-content:space-between;align-items:center;margin-bottom:30px;">
        <h1 style="font-size:1.9em; color:#222;">📊 Reportes y Análisis</h1>
        <a href="../index.php" class="btn-update" style="text-decoration:none;padding:10px 18px;border-radius:8px;background:#007bff;color:#fff;transition:0.3s;">
            ⬅️ Volver al Panel
        </a>
    </div>

    <!-- ====================== -->
    <!-- 🧾 Ventas últimos 7 días -->
    <!-- ====================== -->
    <section style="margin-bottom:50px;">
        <h2 style="margin-bottom:10px; color:#333;">Ventas últimos 7 días</h2>
        <p style="font-size:1.1em;">Total de la semana: 
            <strong style="color:#007bff;">$ <?= number_format($totalSemana, 0, ',', '.') ?></strong>
        </p>

        <div style="background:#fff;padding:20px;border-radius:12px;box-shadow:0 2px 8px rgba(0,0,0,0.1);margin-top:15px;">
            <canvas id="chartVentas" height="100"></canvas>
        </div>

        <table class="data-table" style="margin-top:25px;width:100%;border-collapse:collapse;">
            <thead>
                <tr style="background:#e9ecef;">
                    <th style="padding:10px;">Fecha</th>
                    <th style="padding:10px;">Total del Día</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($ventasDetalle)): ?>
                    <?php foreach ($ventasDetalle as $venta): ?>
                        <tr>
                            <td style="text-align:center;padding:10px;"><?= htmlspecialchars($venta['fecha']) ?></td>
                            <td style="text-align:center;padding:10px;">$ <?= number_format($venta['total'], 0, ',', '.') ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="2" style="text-align:center;padding:12px;">No hay ventas registradas esta semana.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </section>

    <!-- ============================ -->
    <!-- 🏅 Productos más vendidos -->
    <!-- ============================ -->
    <section>
        <h2 style="margin-bottom:10px; color:#333;">Productos más vendidos (últimos 30 días)</h2>

        <div style="background:#fff;padding:20px;border-radius:12px;box-shadow:0 2px 8px rgba(0,0,0,0.1);margin-top:15px;">
            <canvas id="chartProductos" height="100"></canvas>
        </div>

        <table class="data-table" style="margin-top:25px;width:100%;border-collapse:collapse;">
            <thead>
                <tr style="background:#e9ecef;">
                    <th style="padding:10px;">Producto</th>
                    <th style="padding:10px;">Cantidad Vendida</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($productosTop)): ?>
                    <?php foreach ($productosTop as $p): ?>
                        <tr>
                            <td style="text-align:center;padding:10px;"><?= htmlspecialchars($p['nombre']) ?></td>
                            <td style="text-align:center;padding:10px;"><?= (int)$p['vendidos'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="2" style="text-align:center;padding:12px;">No hay registros de ventas recientes.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </section>
</main>

<!-- ============================ -->
<!-- 📈 Gráficas con Chart.js -->
<!-- ============================ -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctxVentas = document.getElementById('chartVentas').getContext('2d');
new Chart(ctxVentas, {
    type: 'line',
    data: {
        labels: <?= json_encode(array_column($ventasDetalle, 'fecha')) ?>,
        datasets: [{
            label: 'Ventas por Día',
            data: <?= json_encode(array_column($ventasDetalle, 'total')) ?>,
            borderColor: '#007bff',
            backgroundColor: 'rgba(0,123,255,0.2)',
            fill: true,
            tension: 0.3
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'bottom' } },
        scales: { y: { beginAtZero: true } }
    }
});

const ctxProductos = document.getElementById('chartProductos').getContext('2d');
new Chart(ctxProductos, {
    type: 'bar',
    data: {
        labels: <?= json_encode(array_column($productosTop, 'nombre')) ?>,
        datasets: [{
            label: 'Cantidad Vendida',
            data: <?= json_encode(array_column($productosTop, 'vendidos')) ?>,
            backgroundColor: ['#007bff','#ffc107','#28a745','#17a2b8','#dc3545']
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true } }
    }
});
</script>

<?php include "../includes/footer.php"; ?>

