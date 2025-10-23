index.php: <?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
require_once "config/conexion.php";
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>InModa - Panel Principal</title>
<link rel="stylesheet" href="assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
/* --- Paleta de Colores Oficial InModa --- */
:root {
    --color-primary-blue: #007bff;
    --color-background-main: #f5f5dc;
    --color-secondary-grey: #d3d3d3;
    --color-text-black: #000000;
    --color-white: #FFFFFF;
    --color-light-grey-text: #666666;
    --color-hover-grey: #bfbfbf;
    --color-button-yellow: #FFD700;
    --color-red: #dc3545;
}

/* --- General --- */
body {
    font-family: 'Poppins', sans-serif;
    background-color: var(--color-background-main);
    margin: 0;
    color: var(--color-text-black);
    overflow-y: auto;
}

/* --- Sidebar --- */
.sidebar {
    width: 260px;
    background-color: var(--color-secondary-grey);
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    position: fixed;
    height: 100vh;
    padding: 15px 0;
    box-shadow: 3px 0 10px rgba(0,0,0,0.1);
    transition: width 0.3s ease;
    z-index: 10;
    border-right: 2px solid rgba(0,0,0,0.05);
}
.sidebar.collapsed { width: 80px; }

/* --- Header del sidebar --- */
.sidebar-header {
    text-align: center;
    position: relative;
}
.sidebar-header img {
    width: 85px;
    transition: width 0.3s ease;
}
.sidebar.collapsed .sidebar-header img { width: 45px; }
.sidebar-header h2 {
    margin: 8px 0 0;
    font-size: 1.3em;
    color: var(--color-text-black);
    background-color: var(--color-white);
    display: inline-block;
    padding: 5px 12px;
    border-radius: 10px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
}
.sidebar.collapsed .sidebar-header h2 { display: none; }

/* --- Botón colapsar --- */
.toggle-btn {
    position: absolute;
    top: 10px;
    right: -15px;
    background-color: var(--color-primary-blue);
    color: var(--color-white);
    border-radius: 50%;
    width: 30px;
    height: 30px;
    cursor: pointer;
    display: flex;
    justify-content: center;
    align-items: center;
    box-shadow: 0 2px 5px rgba(0,0,0,0.2);
}
.toggle-btn:hover { transform: rotate(180deg); }

/* --- Navegación --- */
.sidebar-nav { flex-grow: 1; padding: 10px; overflow-y: auto; }
.sidebar-nav ul { list-style: none; padding: 0; margin: 0; }
.sidebar-nav li { margin-bottom: 8px; }
.sidebar-nav a {
    display: flex;
    align-items: center;
    justify-content: space-between;
    text-decoration: none;
    color: var(--color-text-black);
    background-color: var(--color-white);
    padding: 12px 15px;
    border-radius: 10px;
    box-shadow: 0 1px 4px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
}
.sidebar-nav a:hover {
    background-color: var(--color-primary-blue);
    color: var(--color-white);
    transform: translateX(5px);
}
.sidebar-nav a i { margin-right: 10px; }

/* Submenús */
.submenu {
    list-style: none;
    max-height: 0;
    overflow: hidden;
    background-color: #eaeaea;
    border-radius: 10px;
    margin-top: 5px;
    padding-left: 10px;
    transition: max-height 0.3s ease, padding 0.3s ease;
}
.submenu.active { max-height: 200px; padding: 5px 0; }
.submenu li a {
    background-color: var(--color-white);
    padding: 8px 20px;
    margin: 4px 0;
    border-radius: 8px;
    font-size: 0.95em;
}
.submenu li a:hover {
    background-color: var(--color-primary-blue);
    color: var(--color-white);
}

/* --- Calendario --- */
.calendar-section {
    text-align: center;
    background-color: var(--color-white);
    margin: 10px 20px;
    padding: 10px;
    border-radius: 10px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}
.calendar-section h4 {
    font-size: 1em;
    margin-bottom: 8px;
}
#calendar {
    border: 1px solid var(--color-secondary-grey);
    border-radius: 8px;
    min-height: 120px;
    padding: 10px;
    background-color: var(--color-background-main);
    overflow-y: auto;
}
#editCalendar {
    background-color: var(--color-button-yellow);
    border: none;
    border-radius: 8px;
    padding: 6px 12px;
    margin-top: 8px;
    cursor: pointer;
}
#editCalendar:hover { background-color: #e6c700; }

/* --- Footer icons --- */
.sidebar-footer-icons {
    text-align: center;
    padding: 10px 0;
    border-top: 1px solid rgba(0,0,0,0.1);
}
.sidebar-footer-icons .icon {
    font-size: 22px;
    margin: 0 8px;
    cursor: pointer;
    opacity: 0.7;
    transition: all 0.3s ease;
}
.sidebar-footer-icons .icon:hover {
    opacity: 1;
    transform: scale(1.15);
}

/* --- Main content --- */
.main-content {
    margin-left: 260px;
    padding: 25px;
    background-color: var(--color-background-main);
    min-height: 100vh;
    transition: margin-left 0.3s ease;
}
.sidebar.collapsed ~ .main-content { margin-left: 80px; }

.main-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
}
.notas-btn {
    background-color: var(--color-button-yellow);
    color: var(--color-text-black);
    padding: 10px 15px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
}
.notas-btn:hover { background-color: #e6c700; }

/* Tarjetas resumen */
.summary-cards { display: flex; flex-wrap: wrap; gap: 20px; }
.card {
    background-color: var(--color-white);
    border-radius: 10px;
    padding: 20px;
    flex: 1;
    min-width: 220px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    transition: transform 0.2s ease;
}
.card:hover { transform: translateY(-5px); box-shadow: 0 8px 15px rgba(0,0,0,0.15); }

/* Modal usuario */
.user-modal {
    display: none;
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background: var(--color-white);
    padding: 20px;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    text-align: center;
    z-index: 100;
}
.user-modal.active { display: block; }
.user-modal img {
    width: 80px;
    border-radius: 50%;
}
.user-modal h3 { margin: 10px 0 5px; }
.user-modal p { color: var(--color-light-grey-text); margin: 3px 0; }
</style>
</head>

<body>
<div class="app-container">
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <img src="assets/images/inmoda-logo.png" alt="Logo InModa">
            <h2>InModa</h2>
            <div class="toggle-btn" id="toggleSidebar"><i class="fas fa-angle-left"></i></div>
        </div>

        <nav class="sidebar-nav">
            <ul>
                <li><a href="index.php"><i class="fas fa-home"></i><span>Inicio</span></a></li>
                <li class="has-submenu">
                    <a href="#" class="sidebar-toggle"><i class="fas fa-tshirt"></i><span>Productos</span><i class="fas fa-chevron-down dropdown-arrow"></i></a>
                    <ul class="submenu">
                        <li><a href="agregar_producto.php">Agregar</a></li>
                        <li><a href="modificar_producto.php">Modificar</a></li>
                        <li><a href="eliminar_producto.php">Eliminar</a></li>
                    </ul>
                </li>
                <li class="has-submenu">
                    <a href="#" class="sidebar-toggle"><i class="fas fa-truck"></i><span>Proveedores</span><i class="fas fa-chevron-down dropdown-arrow"></i></a>
                    <ul class="submenu">
                        <li><a href="agregar_proveedores.php">Agregar</a></li>
                        <li><a href="modificar_proveedores.php">Modificar</a></li>
                        <li><a href="eliminar_proveedores.php">Eliminar</a></li>
                    </ul>
                </li>
                <li><a href="ventas.php"><i class="fas fa-cash-register"></i><span>Ventas</span></a></li>
                <li><a href="reportes.php"><i class="fas fa-chart-line"></i><span>Reportes</span></a></li>
                <li><a href="usuarios.php"><i class="fas fa-users"></i><span>Usuarios</span></a></li>
                <li><a href="inventario.php"><i class="fas fa-boxes"></i><span>Inventario</span></a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i><span>Salir</span></a></li>
            </ul>
        </nav>

        <div class="calendar-section">
            <h4>Calendario de Turnos</h4>
            <div id="calendar"></div>
            <button id="editCalendar"><i class="fas fa-pencil-alt"></i> Modificar</button>
        </div>

        <div class="sidebar-footer-icons">
            <i class="fas fa-cog icon" id="settings"></i>
            <i class="fas fa-user-circle icon" id="userInfo"></i>
        </div>
    </div>

    <main class="main-content">
        <div class="main-header">
            <h1>Panel Principal</h1>
            <div>
                <a href="notas.php" class="notas-btn">📝 Notas</a>
                <span><strong><?= htmlspecialchars($_SESSION['usuario'] ?? 'Usuario') ?></strong> — <?= htmlspecialchars($_SESSION['rol'] ?? 'Rol') ?></span>
            </div>
        </div>

        <section class="data-table-container">
            <h2>Resumen rápido del mes</h2>
            <div class="summary-cards">
                <?php
                $productos = $mysqli->query("SELECT COUNT(*) as total FROM productos");
                $ventas = $mysqli->query("SELECT SUM(total) as total_ventas FROM ventas WHERE MONTH(fecha)=MONTH(CURDATE())");
                $proveedores = $mysqli->query("SELECT COUNT(*) as total FROM proveedores");
                $totalP = $productos ? $productos->fetch_assoc()['total'] : 0;
                $totalV = $ventas ? $ventas->fetch_assoc()['total_ventas'] : 0;
                $totalProv = $proveedores ? $proveedores->fetch_assoc()['total'] : 0;
                ?>
                <div class="card"><h3>Total Productos</h3><p><?= $totalP ?></p></div>
                <div class="card"><h3>Ventas del Mes</h3><p>$ <?= number_format($totalV ?? 0, 0, ',', '.') ?></p></div>
                <div class="card"><h3>Proveedores Registrados</h3><p><?= $totalProv ?></p></div>
            </div>
        </section>

        <section class="data-table-container">
            <h2>Accesos rápidos</h2>
            <div style="display:flex;gap:10px;flex-wrap:wrap;">
                <a class="btn-update" href="productos.php">Administrar Productos</a>
                <a class="btn-update" href="ventas.php">Registrar Venta</a>
                <a class="btn-update" href="reportes.php">Ver Reportes</a>
            </div>
        </section>
    </main>
</div>

<!-- Modal usuario -->
<div class="user-modal" id="userModal">
    <img src="assets/images/user-avatar.png" alt="Usuario">
    <h3><?= htmlspecialchars($_SESSION['usuario'] ?? 'Usuario') ?></h3>
    <p><i class="fas fa-circle" style="color:green"></i> En línea</p>
    <p><strong>Rol:</strong> <?= htmlspecialchars($_SESSION['rol'] ?? 'Empleado') ?></p>
</div>

<script src="assets/js/app.js"></script>
<script>
document.querySelectorAll('.sidebar-toggle').forEach(btn=>{
    btn.addEventListener('click', e=>{
        e.preventDefault();
        btn.nextElementSibling.classList.toggle('active');
    });
});
document.getElementById('toggleSidebar').addEventListener('click',()=>{
    const sidebar = document.getElementById('sidebar');
    sidebar.classList.toggle('collapsed');
    document.querySelector('.fa-angle-left').classList.toggle('fa-angle-right');
});
document.getElementById('settings').addEventListener('click',()=>location.href='ajustes.php');
document.getElementById('userInfo').addEventListener('click',()=>{
    document.getElementById('userModal').classList.toggle('active');
});
</script>
</body>
</html> login.php: <?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
require_once "config/conexion.php"; // conexión $mysqli

// Si ya hay sesión activa, redirigir directamente al panel principal
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario']);
    $clave   = $_POST['clave'];

    // Consulta insensible a mayúsculas/minúsculas
    $stmt = $mysqli->prepare("SELECT id, usuario, clave, rol FROM usuarios WHERE LOWER(usuario) = LOWER(?)");
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $res = $stmt->get_result();
    $row = $res->fetch_assoc();

    if ($row) {
        // Verificación de clave en texto plano
        if ($clave === $row['clave']) {
            // Guardar datos de sesión
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['usuario'] = $row['usuario'];
            $_SESSION['rol']     = $row['rol'];

            header("Location: index.php");
            exit;
        } else {
            $error = "Usuario o contraseña incorrectos.";
        }
    } else {
        $error = "Usuario o contraseña incorrectos.";
    }

    $stmt->close();
}
