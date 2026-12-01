<?php
require_once 'Contacto.php';
 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre   = trim($_POST['nombre'] ?? '');
    $correo   = trim($_POST['correo'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');
    $servicio = trim($_POST['servicio'] ?? '');
    $mensaje  = trim($_POST['mensaje'] ?? '');
 
    if (!empty($nombre) && !empty($correo) && !empty($telefono) && !empty($servicio) && !empty($mensaje)) {
        $contacto = new Contacto();
        $guardado = $contacto->registrar($nombre, $correo, $telefono, $servicio, $mensaje);
 
        if ($guardado) {
            header("Location: index.html?status=exito");
            exit();
        } else {
            echo "Error al registrar la información en la base de datos.";
        }
    } else {
        echo "Por favor, completa todos los campos del formulario.";
    }
} else {
    header("Location: index.html");
    exit();
}