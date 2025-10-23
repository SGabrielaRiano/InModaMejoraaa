<?php

session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

require_once "../config/conexion.php";
include "../includes/header.php";
include "../includes/sidebar.php";

$mensaje = "";

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $contacto = trim($_POST['contacto']);
    $telefono = trim($_POST['telefono']);
    $email = trim($_POST['email']);
    $direccion = trim($_POST['direccion']);

    if ($nombre !== "" && $telefono !== "") {
        $stmt = $mysqli->prepare("
            INSERT INTO proveedores (nombre, contacto, telefono, email, direccion)
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->bind_param("sssss", $nombre, $contacto, $telefono, $email, $direccion);

        if ($stmt->execute()) {
            $mensaje = "<div class='alert success'>✅ Proveedor agregado correctamente.</div>";
        } else {
            $mensaje = "<div class='alert error'>❌ Error al agregar proveedor.</div>";
        }

        $stmt->close();
    } else {
        $mensaje = "<div class='alert warning'>⚠️ Los campos Nombre y Teléfono son obligatorios.</div>";
    }
}
?>

<main class="main-content">
    <div class="main-header">
        <h1><i class="fa-solid fa-user-plus"></i> Agregar Proveedor</h1>
        <a href="proveedores.php" class="btn-back"><i class="fa-solid fa-arrow-left"></i> Volver</a>
    </div>

    <?= $mensaje ?>

    <div class="form-container">
        <form method="post">
            <div class="form-grid">
                <div class="form-group">
                    <label>Nombre del Proveedor *</label>
                    <input type="text" name="nombre" required placeholder="Ej: Textiles La Moda">
                </div>

                <div class="form-group">
                    <label>Nombre del Contacto</label>
                    <input type="text" name="contacto" placeholder="Ej: Ana Gómez">
                </div>

                <div class="form-group">
                    <label>Teléfono *</label>
                    <input type="text" name="telefono" required placeholder="Ej: 3004567890">
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="Ej: proveedor@correo.com">
                </div>

                <div class="form-group full-width">
                    <label>Dirección</label>
                    <textarea name="direccion" rows="2" placeholder="Ej: Calle 23 #45-67, Bogotá"></textarea>
                </div>
            </div>

            <button type="submit" class="btn-update"><i class="fa-solid fa-save"></i> Guardar Proveedor</button>
        </form>
    </div>
</main>

<style>
/* --- Estilos para el formulario --- */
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
.form-group textarea {
    width: 100%;
    padding: 8px 10px;
    border: 1px solid var(--color-secondary-grey);
    border-radius: 8px;
    font-size: 14px;
    outline: none;
}

.form-group input:focus,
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

.alert.warning {
    background-color: #fff3cd;
    color: #856404;
}
</style>

<?php include "../includes/footer.php"; ?>
