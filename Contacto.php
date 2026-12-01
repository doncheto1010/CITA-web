<?php
require_once 'Conexion.php';

class Contacto {
    private $conn;
    private $table_name = "contactos";

    public function __construct() {
        $database = new Conexion();
        $this->conn = $database->obtenerConexion();
    }

    public function registrar($nombre, $correo, $telefono, $servicio, $mensaje) {
        try {
            $query = "INSERT INTO " . $this->table_name . " (nombre, correo, telefono, servicio, mensaje) VALUES (:nombre, :correo, :telefono, :servicio, :mensaje)";
            $stmt = $this->conn->prepare($query);

            $nombre = htmlspecialchars(strip_tags($nombre));
            $correo = htmlspecialchars(strip_tags($correo));
            $telefono = htmlspecialchars(strip_tags($telefono));
            $servicio = htmlspecialchars(strip_tags($servicio));
            $mensaje = htmlspecialchars(strip_tags($mensaje));

            $stmt->bindParam(":nombre", $nombre);
            $stmt->bindParam(":correo", $correo);
            $stmt->bindParam(":telefono", $telefono);
            $stmt->bindParam(":servicio", $servicio);
            $stmt->bindParam(":mensaje", $mensaje);

            return $stmt->execute();
        } catch(PDOException $e) {
            return false;
        }
    }
}
?>