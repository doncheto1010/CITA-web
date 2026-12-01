<?php
session_start();

if (!isset($_SESSION['admin_activo'])) {
    header("Location: login.php");
    exit();
}

require_once 'Conexion.php';
$database = new Conexion();
$db = $database->obtenerConexion();

$filtro = $_GET['filtro'] ?? '';
$servicios_permitidos = ['Soporte Tecnico', 'Desarrollo de Software', 'Ciberseguridad', 'Prototipado Digital'];

if (!empty($filtro) && in_array($filtro, $servicios_permitidos)) {
    $query = "SELECT * FROM contactos WHERE servicio = :filtro ORDER BY fecha_registro DESC";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':filtro', $filtro);
} else {
    $query = "SELECT * FROM contactos ORDER BY fecha_registro DESC";
    $stmt = $db->prepare($query);
}

$stmt->execute();
$registros = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Administración - CITA</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <header>
        <h1>Panel de Control - CITA</h1>
        <p>Bienvenido, <strong><?php echo htmlspecialchars($_SESSION['admin_activo']); ?></strong> | <a href="logout.php" style="color: #ffdddd;">Cerrar Sesión</a></p>
    </header>
    <main>
        <section>
            <h2>Solicitudes de Contacto</h2>
            
            <div style="margin-bottom: 15px;">
                <strong>Filtrar por servicio:</strong>
                <a href="panel.php">Todos</a> |
                <a href="panel.php?filtro=Soporte Tecnico">Soporte Técnico</a> |
                <a href="panel.php?filtro=Desarrollo de Software">Desarrollo de Software</a> |
                <a href="panel.php?filtro=Ciberseguridad">Ciberseguridad</a> |
                <a href="panel.php?filtro=Prototipado Digital">Prototipado Digital</a>
            </div>

            <table border="1" cellpadding="8" cellspacing="0" style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Correo</th>
                        <th>Teléfono</th>
                        <th>Servicio</th>
                        <th>Mensaje</th>
                        <th>Fecha</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($registros) > 0): ?>
                        <?php foreach ($registros as $fila): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($fila['id']); ?></td>
                                <td><?php echo htmlspecialchars($fila['nombre']); ?></td>
                                <td><?php echo htmlspecialchars($fila['correo']); ?></td>
                                <td><?php echo htmlspecialchars($fila['telefono']); ?></td>
                                <td><?php echo htmlspecialchars($fila['servicio']); ?></td>
                                <td><?php echo htmlspecialchars($fila['mensaje']); ?></td>
                                <td><?php echo htmlspecialchars($fila['fecha_registro']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" style="text-align: center;">No hay solicitudes registradas con este filtro.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </section>
    </main>
</body>
</html>