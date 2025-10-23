<?php
/**
 * ------------------------------------------------------------
 * Archivo: modules/editar_producto.php
 * Descripción: Permite editar los datos de un producto existente.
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

// Validar ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: productos.php");
    exit;
}

$id = intval($_GET['id']);
$mensaje = "";

// Obtener datos del producto
$stmt = $mysqli->prepare("
    SELECT id, nombre, referencia, categoria_id, proveedor_id, precio, cantidad, descripcion
    FROM productos
    WHERE id = ?
");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$producto = $result->fetch_assoc();
$stmt->close();

if (!$producto) {
    echo "<p style='color:red; text-align:center;'>❌ Producto no encontrado.</p>";
    include "../includes/footer.php";
    exit;
}

// Actualizar producto
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $referencia = trim($_POST['referencia']);
    $categoria = $_POST['categoria'] ?: null;
    $proveedor = $_POST['proveedor'] ?: null;
    $precio = floatval($_POST['precio']);
    $cantidad = intval($_POST['cantidad']);
    $descripcion = trim($_POST['descripcion']);

    $stmt = $mysqli->prepare("
        UPDATE productos
        SET nombre = ?, referencia = ?, categoria_id = ?, proveedor_id = ?, precio = ?, cantidad = ?, descripcion = ?
        WHERE id = ?
    ");
    $stmt->bind_param("ssiiidsi", $nombre, $referencia, $categoria, $proveedor, $precio, $cantidad, $descripcion, $id);

    if ($stmt->execute()) {
        $mensaje = "<div class='alert success'>✅ Producto actualizado correctamente.</div>";
        // Actualizar datos del producto
        $producto = compact('nombre', 'referencia', 'categoria', 'proveedor', 'precio', 'cantidad', 'descripcion');
    } else {
        $mensaje = "<div class='alert error'>❌ Error al actualizar producto.</div>";
    }

    $stmt->close();
}

// Cargar listas de categorías y proveedores
$cats = $mysqli->query("SELECT id, nombre FROM categorias ORDER BY nombre ASC");
$provs = $mysqli->query("SELECT id, nombre FROM proveedores ORDER BY nombre ASC");
?>

<main class="main-content">
    <div class="main-header">
        <h1><i class="fa-solid fa-pen-to-square"></i> Editar Producto</h1>
        <a href="productos.php" class="btn-back"><i class="fa-solid fa-arrow-left"></i> Volver</a>
    </div>

    <?= $mensaje ?>

    <div class="form-container">
        <form method="post">
            <div class="form-grid">
                <div class="form-group">
                    <label>Nombre</label>
                    <input type="text" name="nombre" value="<?= htmlspecialchars($producto['nombre']) ?>" required>
                </div>

                <div class="form-group">
                    <label>Referencia</label>
                    <input type="text" name="referencia" value="<?= htmlspecialchars($producto['referencia']) ?>">
                </div>

                <div class="form-group">
                    <label>Categoría</label>
                    <select name="categoria">
                        <option value="">-- Seleccionar --</option>
                        <?php while ($c = $cats->fetch_assoc()): ?>
                            <option value="<?= $c['id'] ?>" <?= ($c['id'] == $producto['categoria_id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($c['nombre']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Proveedor</label>
                    <select name="proveedor">
                        <option value="">-- Seleccionar --</option>
                        <?php while ($p = $provs->fetch_assoc()): ?>
                            <option value="<?= $p['id'] ?>" <?= ($p['id'] == $producto['proveedor_id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($p['nombre']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Precio</label>
                    <input type="number" name="precio" step="0.01" value="<?= $producto['precio'] ?>" required>
                </div>

                <div class="form-group">
                    <label>Cantidad</label>
                    <input type="number" name="cantidad" value="<?= $producto['cantidad'] ?>" required>
                </div>

                <div class="form-group full-width">
                    <label>Descripción</label>
                    <textarea name="descripcion" rows="3"><?= htmlspecialchars($producto['descripcion']) ?></textarea>
                </div>
            </div>

            <button type="submit" class="btn-update"><i class="fa-solid fa-save"></i> Guardar Cambios</button>
        </form>
    </div>
</main>

<style>
.form-container {
    background: var(--color-white);
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.08);
}

.form-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
}

.form-group label {
    display: block;
    font-weight: 600;
    margin-bottom: 6px;
    color: var(--color-text-black);
}

.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    padding: 8px 10px;
    border: 1px solid var(--color-secondary-grey);
    border-radius: 8px;
    font-size: 14px;
    outline: none;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    border-color: var(--color-primary-blue);
}

.form-group.full-width {
    grid-column: 1 / -1;
}

.btn-update {
    background-color: var(--color-primary-blue);
    color: white;
    border: none;
    padding: 10px 18px;
    border-radius: 8px;
    font-size: 15px;
    font-weight: 600;
    margin-top: 15px;
    cursor: pointer;
    transition: background 0.3s ease;
}

.btn-update:hover {
    background-color: #006edc;
}

.btn-back {
    background-color: var(--color-hover-grey);
    color: black;
    padding: 8px 14px;
    border-radius: 8px;
    text-decoration: none;
    transition: 0.3s;
}

.btn-back:hover {
    background-color: var(--color-secondary-grey);
}

.alert {
    padding: 10px;
    border-radius: 6px;
    margin-bottom: 15px;
    font-weight: 600;
}

.alert.success {
    background-color: #d4edda;
    color: #155724;
}

.alert.error {
    background-color: #f8d7da;
    color: #721c24;
}
</style>

<?php include "../includes/footer.php"; ?>
