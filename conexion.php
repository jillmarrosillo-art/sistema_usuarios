<?php
class Conexion {
    private $host = "localhost";
    private $db_name = "sistema_usuarios";
    private $username = "root"; // Usuario por defecto en XAMPP
    private $password = "";     // Contraseña vacía por defecto en XAMPP
    public $conn;

    public function conectar() {
        $this->conn = null;
        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8",
                $this->username,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $exception) {
            echo "Error de conexión: " . $exception->getMessage();
        }
        return $this->conn;
    }
}
?>