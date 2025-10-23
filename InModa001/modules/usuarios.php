<?php
// modules/usuarios.php
session_start();

// Validar sesión y rol
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}
if ($_SESSION['rol'] !== 'Administrador') {
    header("Location: ../index.php");
    exit;
}

require_once "../config/conexion.php";
include "../includes/header.php";
include "../includes/sidebar.php";

// ============================================
// 🧩 Lógica para agregar nuevo usuario
// ============================================
$mensaje = "";
$tipoMensaje = "success";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_user'])) {
    $usuario = trim($_POST['usuario']);
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $rol = $_POST['rol'];
    $password = trim($_POST['password']);

    if (!empty($usuario) && !empty($password)) {
        // Hash seguro de contraseña
        $passHash = password_hash($password, PASSWORD_BCRYPT);

        // Verificar si el usuario ya existe
        $check = $mysqli->prepare("SELECT id FROM usuarios WHERE usuario = ?");
        $check->bind_param("s", $usuario);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $mensaje = "⚠️ El nombre de usuario ya está registrado.";
            $tipoMensaje = "error";
        } else {
            // Insertar usuario nuevo
            $stmt = $mysqli->prepare("
                INSERT INTO usuarios (usuario, nombre, email, password, rol) 
                VALUES (?, ?, ?, ?, ?)
            ");
            $stmt->bind_param("sssss", $usuario, $nombre, $email, $passHash, $rol);

            if ($stmt->execute()) {
                $mensaje = "✅ Usuario creado exitosamente.";
            } else {
                $mensaje = "❌ Error al crear el usuario. Intenta nuevamente.";
                $tipoMensaje = "error";
            }
            $stmt->close();
        }

        $check->close();
    } else {
        $mensaje = "⚠️ Los campos 'usuario' y 'contraseña' son obligatorios.";
        $tipoMensaje = "error";
    }
}

// Obtener lista de usuarios
$usuarios = $mysqli->query("SELECT id, usuario, nombre, email, rol, creado_en FROM usuarios ORDER BY id DESC");
?>

<main class="main-content" style="padding:25px; background:#f8f9fc; min-height:100vh;">
    <div class="main-header" style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
        <h1 style="font-size:1.8em; color:#222;">👥 Gestión de Usuarios</h1>
        <a href="../index.php" class="btn-update" style="text-decoration:none;padding:8px 14px;border-radius:8px;background:#007bff;color:#fff;">⬅️ Volver al Panel</a>
    </div>

    <?php if ($mensaje): ?>
        <div style="margin-bottom:15px; padding:10px 15px; border-radius:8px;
                    background:<?= $tipoMensaje === 'error' ? '#ffe3e3' : '#d4edda' ?>;
                    color:<?= $tipoMensaje === 'error' ? '#a00' : '#155724' ?>;">
            <?= htmlspecialchars($mensaje) ?>
        </div>
    <?php endif; ?>

    <!-- ============================= -->
    <!-- 📝 Formulario para nuevo usuario -->
    <!-- ============================= -->
    <div class="data-table-container" style="margin-bottom:30px;">
        <form method="post" style="display:flex;flex-wrap:wrap;gap:10px;margin-bottom:20px;">
            <input name="usuario" placeholder="Usuario" required style="flex:1;min-width:150px;">
            <input name="nombre" placeholder="Nombre completo" style="flex:1;min-width:200px;">
            <input name="email" type="email" placeholder="Correo electrónico" style="flex:1;min-width:200px;">
            <select name="rol" style="flex:1;min-width:150px;">
                <option value="Vendedor">Vendedor</option>
                <option value="Administrador">Administrador</option>
            </select>
            <input name="password" type="password" placeholder="Contraseña" required style="flex:1;min-width:150px;">
            <button class="btn-update" type="submit" name="add_user" style="background:#28a745;color:#fff;padding:8px 14px;border-radius:8px;">
                ➕ Crear Usuario
            </button>
        </form>

        <!-- ============================= -->
        <!-- 📋 Tabla de usuarios registrados -->
        <!-- ============================= -->
        <table class="data-table" style="width:100%;border-collapse:collapse;">
            <thead>
                <tr style="background:#e9ecef;">
                    <th style="padding:10px;">ID</th>
                    <th style="padding:10px;">Usuario</th>
                    <th style="padding:10px;">Nombre</th>
                    <th style="padding:10px;">Email</th>
                    <th style="padding:10px;">Rol</th>
                    <th style="padding:10px;">Creado en</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($usuarios && $usuarios->num_rows > 0): ?>
                    <?php while ($u = $usuarios->fetch_assoc()): ?>
                        <tr>
                            <td style="text-align:center;padding:10px;"><?= $u['id'] ?></td>
                            <td style="text-align:center;padding:10px;"><?= htmlspecialchars($u['usuario']) ?></td>
                            <td style="text-align:center;padding:10px;"><?= htmlspecialchars($u['nombre']) ?></td>
                            <td style="text-align:center;padding:10px;"><?= htmlspecialchars($u['email']) ?></td>
                            <td style="text-align:center;padding:10px;"><?= htmlspecialchars($u['rol']) ?></td>
                            <td style="text-align:center;padding:10px;"><?= htmlspecialchars($u['creado_en']) ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="6" style="text-align:center;padding:12px;">No hay usuarios registrados.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

<?php include "../includes/footer.php"; ?>
