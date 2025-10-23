<?php

session_start();
require_once "config/conexion.php";

// Si ya hay una sesión activa, redirige al panel principal
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$error = "";

// Procesar formulario
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $usuario = trim($_POST['usuario']);
    $password = trim($_POST['password']);

    $stmt = $mysqli->prepare("SELECT id, usuario, contrasena, rol FROM usuarios WHERE usuario = ?");
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // Verificación de contraseña
        if (password_verify($password, $user['contrasena'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['usuario'] = $user['usuario'];
            $_SESSION['rol'] = $user['rol'];
            header("Location: index.php");
            exit;
        } else {
            $error = "❌ Contraseña incorrecta.";
        }
    } else {
        $error = "⚠️ Usuario no encontrado.";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>InModa - Iniciar Sesión</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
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

body {
    font-family: 'Poppins', sans-serif;
    background-color: var(--color-background-main);
    margin: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

.login-container {
    background: var(--color-white);
    padding: 40px;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.15);
    width: 380px;
    text-align: center;
}

.login-container img {
    width: 120px;
    margin-bottom: 15px;
}

.login-container h2 {
    color: var(--color-primary-blue);
    margin-bottom: 25px;
}

.input-group {
    margin-bottom: 20px;
    text-align: left;
}

.input-group label {
    display: block;
    margin-bottom: 5px;
    color: var(--color-light-grey-text);
    font-weight: 500;
}

.input-group input {
    width: 100%;
    padding: 12px;
    border-radius: 8px;
    border: 1px solid var(--color-secondary-grey);
    outline: none;
    transition: border-color 0.3s ease;
    font-size: 15px;
}

.input-group input:focus {
    border-color: var(--color-primary-blue);
}

.btn-login {
    background-color: var(--color-button-yellow);
    border: none;
    color: var(--color-text-black);
    font-weight: bold;
    padding: 12px 20px;
    border-radius: 8px;
    cursor: pointer;
    width: 100%;
    transition: background-color 0.3s ease, transform 0.2s ease;
}

.btn-login:hover {
    background-color: #ffcc00;
    transform: scale(1.02);
}

.message {
    padding: 12px;
    border-radius: 8px;
    margin-bottom: 15px;
    font-weight: 500;
    animation: fadeIn 0.5s ease;
}

.message.error {
    background-color: rgba(220,53,69,0.1);
    color: var(--color-red);
    border: 1px solid var(--color-red);
}

.message.success {
    background-color: rgba(40,167,69,0.1);
    color: #28a745;
    border: 1px solid #28a745;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-5px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>
</head>

<body>
<div class="login-container">
    <img src="assets/images/inmoda-logo.png" alt="Logo InModa">
    <h2>Iniciar Sesión</h2>

    <!-- Mensajes -->
    <?php if (isset($_GET['logout']) && $_GET['logout'] === 'success'): ?>
        <div class="message success">👋 Has cerrado sesión correctamente.</div>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
        <div class="message error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="input-group">
            <label for="usuario">Usuario</label>
            <input type="text" name="usuario" id="usuario" required>
        </div>
        <div class="input-group">
            <label for="password">Contraseña</label>
            <input type="password" name="password" id="password" required>
        </div>
        <button type="submit" class="btn-login">Acceder</button>
    </form>
</div>
</body>
</html>
