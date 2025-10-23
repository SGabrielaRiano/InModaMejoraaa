<?php

session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

require_once "../config/conexion.php";

// Verificar si se recibe el ID del proveedor
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: proveedores.php?msg=error_id");
    exit;
}

$id = (int) $_GET['id'];

// Verificar si el proveedor existe
$stmt = $mysqli->prepare("SELECT id, nombre FROM proveedores WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 0) {
    $stmt->close();
    header("Location: proveedores.php?msg=no_existente");
    exit;
}

$proveedor = $resultado->fetch_assoc();
$stmt->close();

// Verificar si el proveedor tiene productos asociados
$stmtCheck = $mysqli->prepare("SELECT COUNT(*) AS total FROM productos WHERE proveedor_id = ?");
$stmtCheck->bind_param("i", $id);
$stmtCheck->execute();
$total = $stmtCheck->get_result()->fetch_assoc()['total'];
$stmtCheck->close();

if ($total > 0) {
    // No se puede eliminar porque tiene productos asociados
    header("Location: proveedores.php?msg=tiene_productos");
    exit;
}

// Eliminar el proveedor
$stmtDel = $mysqli->prepare("DELETE FROM proveedores WHERE id = ?");
$stmtDel->bind_param("i", $id);

if ($stmtDel->execute()) {
    $mensaje = "success";
} else {
    $mensaje = "error";
}

$stmtDel->close();

// Redirigir con mensaje
header("Location: proveedores.php?msg=$mensaje");
exit;
