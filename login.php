<?php
session_start();
if (isset($_SESSION['admin_activo'])) {
    header("Location: panel.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - CITA Administración</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <header>
        <h1>Acceso Administrativo - CITA</h1>
    </header>
    <main>
        <section>
            <?php if(isset($_GET['error'])): ?>
                <p style="color: red; font-weight: bold;">Error: Credenciales incorrectas.</p>
            <?php endif; ?>
            
            <form action="auth.php" method="POST">
                <label for="usuario">Usuario:</label><br>
                <input type="text" id="usuario" name="usuario" style="width: 100%; padding: 10px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px;" required><br><br>
                
                <label for="password">Contraseña:</label><br>
                <input type="password" id="password" name="password" style="width: 100%; padding: 10px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px;" required><br><br>
                
                <button type="submit">Ingresar</button>
                <button type="button" style="background-color: #cccccc; color: #333333; margin-left: 10px;" onclick="window.location.href='index.html'">Cancelar</button>
            </form>
        </section>
    </main>
</body>
</html>