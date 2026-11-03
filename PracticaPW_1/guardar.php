<?php
require_once('conexion.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre  = trim($_POST['nombre'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $asunto  = trim($_POST['asunto'] ?? '');
    $mensaje = trim($_POST['mensaje'] ?? '');

    // Validar vacíos o espacios en blanco
    if (empty($nombre) || empty($email) || empty($asunto) || empty($mensaje)) {
        die("Error: Todos los campos son obligatorios y no deben contener solo espacios[cite: 5].");
    }

    // Validar formato de correo
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Error: Formato de correo electrónico no válido.");
    }

    // Validar límite de caracteres
    if (mb_strlen($nombre) > 100 || mb_strlen($email) > 150 || mb_strlen($asunto) > 150 || mb_strlen($mensaje) > 2000) {
        die("Error: Ha superado la longitud máxima de caracteres permitida[cite: 4, 7].");
    }

    // Inserción mediante consulta preparada MySQLi
    $stmt = $conexion->prepare("INSERT INTO mensajes (nombre, email, asunto, mensaje) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $nombre, $email, $asunto, $mensaje);

    if ($stmt->execute()) {
        echo "<script>alert('¡Mensaje enviado y registrado con éxito!'); window.location.href='ver_mensajes.php';</script>";
    } else {
        echo "Error al guardar en la base de datos: " . $stmt->error;
    }

    $stmt->close();
    $conexion->close();
}
?>