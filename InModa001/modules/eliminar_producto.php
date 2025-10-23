<?php

session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

require_once "../config/conexion.php";

// Validar el ID del producto
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: productos.php?msg=error_id");
    exit;
}

$id = (int) $_GET['id'];

// Verificar si el producto existe
$stmt = $mysqli->prepare("SELECT id, nombre FROM productos WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 0) {
    $stmt->close();
    header("Location: productos.php?msg=no_existente");
    exit;
}

$producto = $resultado->fetch_assoc();
$stmt->close();

// Eliminar registros dependientes primero (si existen)
$mysqli->query("DELETE FROM inventario WHERE producto_id = $id");

// Eliminar el producto
$stmtDel = $mysqli->prepare("DELETE FROM productos WHERE id = ?");
$stmtDel->bind_param("i", $id);

if ($stmtDel->execute()) {
    $mensaje = "success";
} else {
    $mensaje = "error";
}

$stmtDel->close();

// Redirigir con mensaje
header("Location: productos.php?msg=$mensaje");
exit;
