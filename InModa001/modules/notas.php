<?php

session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

require_once "../config/conexion.php";
include "../includes/header.php";
include "../includes/sidebar.php";

$uid = $_SESSION['user_id'];
$msg = "";

// Guardar nota
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['guardar_nota'])) {
    $titulo = trim($_POST['titulo']);
    $contenido = trim($_POST['contenido']);
    if ($titulo && $contenido) {
        $stmt = $mysqli->prepare("INSERT INTO notas (usuario_id, titulo, contenido) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $uid, $titulo, $contenido);
        if ($stmt->execute()) {
            $msg = "✅ Nota guardada correctamente.";
        } else {
            $msg = "❌ Error al guardar la nota.";
        }
        $stmt->close();
    } else {
        $msg = "⚠️ Todos los campos son obligatorios.";
    }
}

// Eliminar nota
if (isset($_GET['eliminar']) && is_numeric($_GET['eliminar'])) {
    $id_nota = (int)$_GET['eliminar'];
    $stmt = $mysqli->prepare("DELETE FROM notas WHERE id = ? AND usuario_id = ?");
    $stmt->bind_param("ii", $id_nota, $uid);
    if ($stmt->execute()) {
        $msg = "🗑️ Nota eliminada correctamente.";
    } else {
        $msg = "❌ Error al eliminar la nota.";
    }
    $stmt->close();
}

// Consultar notas del usuario
$stmt = $mysqli->prepare("SELECT id, titulo, contenido, creado_en FROM notas WHERE usuario_id = ? ORDER BY id DESC");
$stmt->bind_param("i", $uid);
$stmt->execute();
$notasRes = $stmt->get_result();
?>

<main class="main-content">
    <div class="main-header">
        <h1>📝 Mis Notas</h1>
    </div>

    <?php if ($msg): ?>
        <div class="mensaje"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <section class="form-section">
        <form method="post" class="form-nota">
            <label for="titulo">Título</label>
            <input id="titulo" name="titulo" type="text" required placeholder="Ejemplo: Pendientes de la semana">

            <label for="contenido">Contenido</label>
            <textarea id="contenido" name="contenido" rows="5" required placeholder="Escribe aquí tu nota..."></textarea>

            <button class="btn-update" type="submit" name="guardar_nota">💾 Guardar nota</button>
        </form>
    </section>

    <section class="notas-section">
        <h2>📚 Notas Guardadas</h2>
        <?php if ($notasRes->num_rows > 0): ?>
            <div class="notas-grid">
                <?php while($n = $notasRes->fetch_assoc()): ?>
                    <div class="nota-card">
                        <h3><?= htmlspecialchars($n['titulo']) ?></h3>
                        <p><?= htmlspecialchars(substr($n['contenido'], 0, 120)) ?><?= strlen($n['contenido']) > 120 ? '...' : '' ?></p>
                        <small>📅 <?= htmlspecialchars($n['creado_en']) ?></small>
                        <a class="btn-delete" href="?eliminar=<?= $n['id'] ?>" onclick="return confirm('¿Seguro que deseas eliminar esta nota?');">Eliminar</a>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <p class="no-notas">Aún no tienes notas guardadas.</p>
        <?php endif; ?>
    </section>
</main>

<style>
.mensaje {
    background-color: #f8f9fa;
    border-left: 5px solid var(--color-primary-blue);
    padding: 10px 15px;
    border-radius: 6px;
    margin-bottom: 20px;
    color: var(--color-text-black);
    font-weight: 500;
}

.form-section {
    background-color: var(--color-white);
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.08);
    margin-bottom: 30px;
    max-width: 600px;
}

.form-nota {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.form-nota input, .form-nota textarea {
    border: 1px solid #ccc;
    border-radius: 8px;
    padding: 10px;
    font-size: 0.95em;
    resize: none;
}

.form-nota input:focus, .form-nota textarea:focus {
    border-color: var(--color-primary-blue);
    box-shadow: 0 0 5px rgba(10,132,255,0.3);
    outline: none;
}

.notas-section h2 {
    margin-bottom: 15px;
}

.notas-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    gap: 15px;
}

.nota-card {
    background-color: var(--color-white);
    border-left: 5px solid var(--color-primary-blue);
    border-radius: 8px;
    padding: 15px;
    box-shadow: 0 3px 6px rgba(0,0,0,0.1);
    position: relative;
    transition: transform 0.2s ease;
}

.nota-card:hover {
    transform: translateY(-5px);
}

.nota-card h3 {
    margin: 0 0 5px 0;
    color: var(--color-text-black);
}

.nota-card p {
    color: var(--color-light-grey-text);
    margin-bottom: 8px;
}

.nota-card small {
    display: block;
    font-size: 0.8em;
    color: var(--color-light-grey-text);
}

.btn-delete {
    position: absolute;
    top: 10px;
    right: 10px;
    color: var(--color-red);
    text-decoration: none;
    font-weight: bold;
    transition: color 0.3s;
}

.btn-delete:hover {
    color: #a30000;
}

.no-notas {
    color: var(--color-light-grey-text);
    font-style: italic;
}
</style>

<?php include "../includes/footer.php"; ?>

