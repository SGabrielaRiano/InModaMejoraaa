<?php
// modules/ventas.php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

require_once "../config/conexion.php";
include "../includes/header.php";
include "../includes/sidebar.php";

// ============================================
// 🧩 Cargar productos disponibles
// ============================================
$productos = $mysqli->query("SELECT id, nombre, precio, cantidad FROM productos ORDER BY nombre ASC");

// ============================================
// 🧾 Registro de venta
// ============================================
$mensaje = "";
$tipoMensaje = "success";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['producto_id'])) {
    $producto_id = (int)$_POST['producto_id'];
    $cantidad = (int)$_POST['cantidad'];

    if ($producto_id <= 0 || $cantidad <= 0) {
        $mensaje = "⚠️ Debes seleccionar un producto y una cantidad válida.";
        $tipoMensaje = "error";
    } else {
        // Consultar información del producto
        $stmt = $mysqli->prepare("SELECT precio, cantidad FROM productos WHERE id = ?");
        $stmt->bind_param("i", $producto_id);
        $stmt->execute();
        $r = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$r) {
            $mensaje = "❌ Producto no encontrado.";
            $tipoMensaje = "error";
        } elseif ($r['cantidad'] < $cantidad) {
            $mensaje = "⚠️ Stock insuficiente. Solo hay {$r['cantidad']} unidades disponibles.";
            $tipoMensaje = "error";
        } else {
            $precio_unit = $r['precio'];
            $total = $precio_unit * $cantidad;

            $mysqli->begin_transaction();
            try {
                // Insertar venta
                $stmt = $mysqli->prepare("INSERT INTO ventas (usuario_id, total) VALUES (?, ?)");
                $stmt->bind_param("id", $_SESSION['user_id'], $total);
                $stmt->execute();
                $venta_id = $stmt->insert_id;
                $stmt->close();

                // Detalle de venta
                $stmt2 = $mysqli->prepare("INSERT INTO venta_detalle (venta_id, producto_id, cantidad, precio_unitario) VALUES (?, ?, ?, ?)");
                $stmt2->bind_param("iiid", $venta_id, $producto_id, $cantidad, $precio_unit);
                $stmt2->execute();
                $stmt2->close();

                // Actualizar inventario del producto
                $stmt3 = $mysqli->prepare("UPDATE productos SET cantidad = cantidad - ? WHERE id = ?");
                $stmt3->bind_param("ii", $cantidad, $producto_id);
                $stmt3->execute();
                $stmt3->close();

                // Registrar movimiento en inventario
                $stmt4 = $mysqli->prepare("INSERT INTO inventario (producto_id, movimiento, cantidad) VALUES (?, 'Salida', ?)");
                $stmt4->bind_param("ii", $producto_id, $cantidad);
                $stmt4->execute();
                $stmt4->close();

                $mysqli->commit();
                $mensaje = "✅ Venta registrada exitosamente. Total: <strong>$" . number_format($total, 0, ',', '.') . "</strong>";
            } catch (Exception $e) {
                $mysqli->rollback();
                $mensaje = "❌ Error al registrar la venta. Intenta nuevamente.";
                $tipoMensaje = "error";
            }
        }
    }
}
?>

<main class="main-content" style="padding:25px; background:#f8f9fc; min-height:100vh;">
    <div class="main-header" style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
        <h1 style="font-size:1.8em; color:#222;">🛒 Registrar Venta</h1>
        <a href="../index.php" class="btn-update" style="text-decoration:none;padding:8px 14px;border-radius:8px;background:#007bff;color:#fff;">
            ⬅️ Volver al Panel
        </a>
    </div>

    <?php if ($mensaje): ?>
        <div style="margin-bottom:15px; padding:10px 15px; border-radius:8px;
                    background:<?= $tipoMensaje === 'error' ? '#ffe3e3' : '#d4edda' ?>;
                    color:<?= $tipoMensaje === 'error' ? '#a00' : '#155724' ?>;">
            <?= $mensaje ?>
        </div>
    <?php endif; ?>

    <!-- ============================= -->
    <!-- 🧾 Formulario de registro de venta -->
    <!-- ============================= -->
    <div class="data-table-container" style="background:#fff;padding:20px;border-radius:12px;box-shadow:0 2px 8px rgba(0,0,0,0.1);max-width:700px;margin:auto;">
        <form method="post" style="display:flex;flex-direction:column;gap:15px;">
            <div>
                <label style="font-weight:600;">Producto</label><br>
                <select name="producto_id" required style="width:100%;padding:8px;border-radius:6px;border:1px solid #ccc;">
                    <option value="">-- Seleccionar producto --</option>
                    <?php while ($p = $productos->fetch_assoc()): ?>
                        <option value="<?= $p['id'] ?>">
                            <?= htmlspecialchars($p['nombre']) ?> — Stock: <?= $p['cantidad'] ?> — $<?= number_format($p['precio'], 0, ',', '.') ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div>
                <label style="font-weight:600;">Cantidad</label><br>
                <input name="cantidad" type="number" min="1" value="1" required style="width:100%;padding:8px;border-radius:6px;border:1px solid #ccc;">
            </div>

            <button class="btn-update" type="submit" style="background:#28a745;color:#fff;padding:10px;border-radius:8px;cursor:pointer;">
                💰 Confirmar Venta
            </button>
        </form>
    </div>
</main>

<?php include "../includes/footer.php"; ?>
