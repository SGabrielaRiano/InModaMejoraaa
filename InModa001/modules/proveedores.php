<?php

session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

require_once "../config/conexion.php";
include "../includes/header.php";
include "../includes/sidebar.php";

// --- Agregar proveedor ---
$mensaje = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_proveedor'])) {
    $nombre = trim($_POST['nombre']);
    $nit = trim($_POST['nit']);
    $tel = trim($_POST['telefono']);
    $correo = trim($_POST['correo']);
    $dir = trim($_POST['direccion']);

    if ($nombre !== "") {
        $stmt = $mysqli->prepare("INSERT INTO proveedores (nombre, nit, telefono, correo, direccion) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $nombre, $nit, $tel, $correo, $dir);
        if ($stmt->execute()) {
            $mensaje = "Proveedor agregado correctamente ✅";
        } else {
            $mensaje = "Error al agregar proveedor ❌";
        }
        $stmt->close();
    }
}

// --- Consultar proveedores ---
$res = $mysqli->query("SELECT * FROM proveedores ORDER BY id DESC");
?>

<main class="main-content">
    <div class="main-header">
        <h1>🏢 Gestión de Proveedores</h1>
    </div>

    <?php if ($mensaje): ?>
        <div class="alert"><?= htmlspecialchars($mensaje) ?></div>
    <?php endif; ?>

    <div class="data-table-container">
        <h2 class="section-title">➕ Agregar Nuevo Proveedor</h2>
        <form method="post" class="form-proveedor">
            <input name="nombre" placeholder="Nombre del proveedor" required>
            <input name="nit" placeholder="NIT o identificación">
            <input name="telefono" placeholder="Teléfono">
            <input name="correo" type="email" placeholder="Correo electrónico">
            <input name="direccion" placeholder="Dirección">
            <button class="btn-add" type="submit" name="add_proveedor">Guardar proveedor</button>
        </form>

        <h2 class="section-title">📋 Lista de Proveedores</h2>
        <?php if ($res && $res->num_rows > 0): ?>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>NIT</th>
                        <th>Teléfono</th>
                        <th>Correo</th>
                        <th>Dirección</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($p = $res->fetch_assoc()): ?>
                        <tr>
                            <td><?= $p['id'] ?></td>
                            <td><?= htmlspecialchars($p['nombre']) ?></td>
                            <td><?= htmlspecialchars($p['nit']) ?></td>
                            <td><?= htmlspecialchars($p['telefono']) ?></td>
                            <td><?= htmlspecialchars($p['correo']) ?></td>
                            <td><?= htmlspecialchars($p['direccion']) ?></td>
                            <td class="acciones">
                                <a href="modificar_proveedores.php?id=<?= $p['id'] ?>" class="btn-edit">✏️ Editar</a>
                                <a href="eliminar_proveedores.php?id=<?= $p['id'] ?>" class="btn-delete" onclick="return confirm('¿Eliminar este proveedor?');">🗑️ Eliminar</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="no-data">No hay proveedores registrados.</p>
        <?php endif; ?>
    </div>
</main>

<style>
.main-header h1 {
    font-size: 1.8em;
    font-weight: 700;
    color: var(--color-text-black);
}

.section-title {
    margin: 15px 0;
    font-weight: 600;
    color: var(--color-primary-blue);
    border-left: 4px solid var(--color-primary-blue);
    padding-left: 8px;
}

.alert {
    background-color: #e8f5e9;
    color: #2e7d32;
    border-radius: 8px;
    padding: 10px 15px;
    margin: 15px 0;
    font-weight: 500;
}

.form-proveedor {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 25px;
}

.form-proveedor input {
    flex: 1 1 calc(33.333% - 10px);
    padding: 8px;
    border-radius: 6px;
    border: 1px solid #ccc;
    background: #fff;
}

.btn-add {
    background-color: var(--color-primary-blue);
    color: #fff;
    border: none;
    padding: 10px 15px;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 500;
    transition: background-color 0.3s ease;
}

.btn-add:hover {
    background-color: #0056b3;
}

.data-table-container {
    background: var(--color-white);
    border-radius: 10px;
    padding: 20px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.08);
}

.data-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}

.data-table th {
    background-color: var(--color-primary-blue);
    color: white;
    text-transform: uppercase;
    padding: 10px;
    font-size: 0.85em;
}

.data-table td {
    border-bottom: 1px solid #eee;
    padding: 8px 10px;
}

.data-table tr:hover {
    background: #f9fbff;
}

.acciones {
    display: flex;
    gap: 8px;
}

.btn-edit, .btn-delete {
    text-decoration: none;
    font-weight: 600;
    border-radius: 6px;
    padding: 5px 10px;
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
    padding: 15px 0;
}
</style>

<?php include "../includes/footer.php"; ?>
