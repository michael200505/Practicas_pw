<?php require_once('conexion.php'); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Contacto - PICASSE Store</title>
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
            </ul>
        </nav>
    </header>

    <div class="contenedor-principal">
        <main>
            <h2>Formulario de Consulta y Pedidos</h2>
            <p>Déjanos tus datos para solicitar tu carcasa personalizada o pedir información sobre nuestros vapes.</p>
            <form action="guardar.php" method="POST">
                <fieldset>
                    <legend>Realizar una Cotización</legend>
                    
                    <div class="campo">
                        <label for="nombre">Nombre Completo:</label>
                        <input type="text" id="nombre" name="nombre" maxlength="100" required placeholder="Ej. Michael Muy">
                    </div>

                    <div class="campo">
                        <label for="email">Correo Electrónico:</label>
                        <input type="email" id="email" name="email" maxlength="150" required placeholder="tu@correo.com">
                    </div>

                    <div class="campo">
                        <label for="asunto">Producto de Interés / Asunto:</label>
                        <input type="text" id="asunto" name="asunto" maxlength="150" required placeholder="Ej. Cotización carcasa iPhone 14 o Vape Desechable">
                    </div>

                    <div class="campo">
                        <label for="mensaje">Detalles del mensaje:</label>
                        <textarea id="mensaje" name="mensaje" rows="5" maxlength="2000" required placeholder="Describe el diseño que deseas o el sabor de vape que buscas..."></textarea>
                    </div>

                    <button type="submit">Enviar Mensaje</button>
                </fieldset>
            </form>
        </main>

        <aside>
            <h3>Consultas Almacenadas</h3>
            <p><a href="ver_mensajes.php">Ver lista de mensajes recibidos</a></p>
        </aside>
    </div>

    <footer>
        <p>Desarrollado por: Edison Muy | Contacto: <a href="mailto:edisonmuy@gmail.com">Enviar Correo</a></p>
        <p>&copy; 2026 PICASSE. Todos los derechos reservados.</p>
    </footer>
</body>
</html>