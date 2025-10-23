<?php
/**
 * ------------------------------------------------------------
 * Archivo: modules/agregar_producto.php
 * Descripción: Permite registrar un nuevo producto en el sistema,
 *              con validaciones y diseño profesional.
 * Proyecto: InModa - Sistema de Inventario
 * ------------------------------------------------------------
 */

session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

require_once "../config/conexion.php";
include "../includes/header.php";
include "../includes/sidebar.php";

$mensaje = "";
$mensaje_tipo = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitizar y validar datos
    $nombre = trim($_POST['nombre']);
    $referencia = trim($_POST['referencia']);
    $categoria = !empty($_POST['categoria']) ? (int)$_POST['categoria'] : null;
    $proveedor = !empty($_POST['proveedor']) ? (int)$_POST['proveedor'] : null;
    $precio = isset($_POST['precio']) ? (float)$_POST['precio'] : 0;
    $cantidad = isset($_POST['cantidad']) ? (int)$_POST['cantidad'] : 0;
    $desc = trim($_POST['descripcion']);

    if ($nombre && $precio >= 0 && $cantidad >= 0) {
        // Insertar producto
        $stmt = $mysqli->prepare("
            INSERT INTO productos (nombre, referencia, categoria_id, proveedor_id, precio, cantidad, descripcion)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->bind_param("ssiiids", $nombre, $referencia, $categoria, $proveedor, $precio, $cantidad, $desc);

        if ($stmt->execute()) {
            $pid = $stmt->insert_id;

            // Registrar movimiento en inventario
            $stmt2 = $mysqli->prepare("INSERT INTO inventario (producto_id, movimiento, cantidad) VALUES (?, 'Entrada', ?)");
            $stmt2->bind_param("ii", $pid, $cantidad);
            $stmt2->execute();
            $stmt2->close();

            $mensaje = "✅ Producto agregado correctamente.";
            $mensaje_tipo = "success";
        } else {
            $mensaje = "❌ Error al agregar el producto.";
            $mensaje_tipo = "error";
        }

        $stmt->close();
    } else {
        $mensaje = "⚠️ Debes completar todos los campos obligatorios.";
        $mensaje_tipo = "error";
    }
}

// Cargar categorías y proveedores
$cats = $mysqli->query("SELECT id, nombre FROM categorias ORDER BY nombre ASC");
$provs = $mysqli->query("SELECT id, nombre FROM proveedores ORDER BY nombre ASC");
?>

<main class="main-content">
    <div class="main-header">
        <h1><i class="fa-solid fa-box-open"></i> Agregar Producto</h1>
    </div>

    <?php if ($mensaje): ?>
        <div class="alert <?= $mensaje_tipo ?>">
            <?= htmlspecialchars($mensaje) ?>
        </div>
    <?php endif; ?>

    <div class="form-container">
        <form method="post" class="form-card">
            <div class="form-group">
                <label>Nombre <span>*</span></label>
                <input type="text" name="nombre" required>
            </div>

            <div class="form-group">
                <label>Referencia</label>
                <input type="text" name="referencia">
            </div>

            <div class="form-group">
                <label>Categoría</label>
                <select name="categoria">
                    <option value="">-- Seleccionar --</option>
                    <?php while ($c = $cats->fetch_assoc()): ?>
                        <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nombre']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Proveedor</label>
                <select name="proveedor">
                    <option value="">-- Seleccionar --</option>
                    <?php while ($p = $provs->fetch_assoc()): ?>
                        <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['nombre']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Precio ($)</label>
                <input type="number" name="precio" step="0.01" min="0" required>
            </div>

            <div class="form-group">
                <label>Cantidad</label>
                <input type="number" name="cantidad" min="0" required>
            </div>

            <div class="form-group">
                <label>Descripción</label>
                <textarea name="descripcion" rows="3"></textarea>
            </div>

            <button type="submit" class="btn-primary"><i class="fa-solid fa-save"></i> Guardar producto</button>
        </form>
    </div>
</main>

<style>
.form-container {
    display: flex;
    justify-content: center;
    margin: 25px;
}

.form-card {
    background: var(--color-white);
    padding: 35px;
    border-radius: 14px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    width: 480px;
    animation: fadeIn 0.4s ease;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    font-weight: 600;
    color: var(--color-text-black);
    display: block;
    margin-bottom: 6px;
}

.form-group span {
    color: #dc3545;
}

.form-group input, .form-group select, .form-group textarea {
    width: 100%;
    padding: 10px;
    border: 1px solid var(--color-secondary-grey);
    border-radius: 8px;
    font-size: 15px;
    background-color: #fdfdfd;
    transition: border-color 0.3s ease, box-shadow 0.3s ease;
}

.form-group input:focus, .form-group select:focus, .form-group textarea:focus {
    border-color: var(--color-primary-blue);
    box-shadow: 0 0 4px rgba(10,132,255,0.3);
    outline: none;
}

.btn-primary {
    background-color: var(--color-primary-blue);
    color: white;
    font-weight: 600;
    border: none;
    padding: 12px 18px;
    border-radius: 8px;
    cursor: pointer;
    width: 100%;
    transition: background-color 0.3s ease, transform 0.2s ease;
}

.btn-primary:hover {
    background-color: #006edc;
    transform: scale(1.02);
}

.alert {
    text-align: center;
    padding: 12px;
    margin: 15px auto;
    border-radius: 8px;
    width: 80%;
    font-weight: 500;
    animation: fadeIn 0.5s ease;
}

.alert.success {
    background-color: rgba(40,167,69,0.1);
    color: #28a745;
    border: 1px solid #28a745;
}

.alert.error {
    background-color: rgba(220,53,69,0.1);
    color: #dc3545;
    border: 1px solid #dc3545;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-8px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>

<?php include "../includes/footer.php"; ?>
