<?php require_once('conexion.php'); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Consulta de Mensajes - PICASSE Store</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <header>
        <div class="logo-contenedor">
            <img src="img/logo.jpeg" alt="Logo PICASSE" class="img-logo">
            <h1>PICASSE</h1>
        </div>
        <nav>
            <ul>
                <li><a href="index.html">Inicio</a></li>
                <li><a href="pagina2.html">Catálogo</a></li>
                <li><a href="pagina3.html">Galería</a></li>
                <li><a href="pagina4.html">Nosotros</a></li>
                <li><a href="contacto.php">Contacto</a></li>
                <li><a href="ver_mensajes.php">Ver Mensajes</a></li>
            </ul>
        </nav>
    </header>

    <div class="contenedor-principal">
        <main>
            <h2>Mensajes y Cotizaciones Almacenadas</h2>
            <?php
            $sql = "SELECT nombre, email, asunto, mensaje, fecha_registro FROM mensajes ORDER BY fecha_registro DESC";
            $resultado = $conexion->query($sql);

            if ($resultado && $resultado->num_rows > 0) {
                echo "<table>
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Email</th>
                                <th>Asunto</th>
                                <th>Mensaje</th>
                                <th>Fecha Registro</th>
                            </tr>
                        </thead>
                        <tbody>";
                while ($fila = $resultado->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($fila['nombre']) . "</td>";
                    echo "<td>" . htmlspecialchars($fila['email']) . "</td>";
                    echo "<td>" . htmlspecialchars($fila['asunto']) . "</td>";
                    echo "<td>" . htmlspecialchars($fila['mensaje']) . "</td>";
                    echo "<td>" . htmlspecialchars($fila['fecha_registro']) . "</td>";
                    echo "</tr>";
                }
                echo "</tbody></table>";
            } else {
                echo "<p>No existen mensajes registrados.</p>";
            }
            ?>
        </main>
    </div>

    <footer>
        <p>Desarrollado por: Edison Muy | Contacto: <a href="mailto:edisonmuy@gmail.com">Enviar Correo</a></p>
        <p>&copy; 2026 PICASSE. Todos los derechos reservados.</p>
    </footer>
</body>
</html>