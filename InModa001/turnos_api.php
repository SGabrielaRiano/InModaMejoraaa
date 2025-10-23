<?php
require_once "config/conexion.php";

$accion = $_GET['accion'] ?? '';

if ($accion === 'listar') {
    $result = $mysqli->query("SELECT * FROM turnos ORDER BY fecha ASC");
    $turnos = [];
    while ($row = $result->fetch_assoc()) {
        $turnos[] = $row;
    }
    echo json_encode($turnos);
    exit;
}

if ($accion === 'agregar' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $empleado = $_POST['empleado'] ?? '';
    $fecha = $_POST['fecha'] ?? '';
    $horario = $_POST['horario'] ?? '';
    if ($empleado && $fecha && $horario) {
        $stmt = $mysqli->prepare("INSERT INTO turnos (empleado, fecha, horario) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $empleado, $fecha, $horario);
        $stmt->execute();
        echo json_encode(["success" => true]);
    } else {
        echo json_encode(["success" => false]);
    }
    exit;
}

if ($accion === 'editar' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id']);
    $empleado = $_POST['empleado'] ?? '';
    $fecha = $_POST['fecha'] ?? '';
    $horario = $_POST['horario'] ?? '';
    $stmt = $mysqli->prepare("UPDATE turnos SET empleado=?, fecha=?, horario=? WHERE id=?");
    $stmt->bind_param("sssi", $empleado, $fecha, $horario, $id);
    $stmt->execute();
    echo json_encode(["success" => true]);
    exit;
}

if ($accion === 'eliminar' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id']);
    $mysqli->query("DELETE FROM turnos WHERE id = $id");
    echo json_encode(["success" => true]);
    exit;
}
?>
