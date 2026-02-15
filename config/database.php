<?php
/**
 * Clase encargada únicamente de la conexión a la base de datos.
 * Principio SOLID aplicado:
 * - Single Responsibility Principle (SRP)
 */
class Database
{
    private string $host = "localhost";
    private string $db_name = "crud_api";
    private string $username = "root";
    private string $password = "";
    private ?PDO $conn = null;

    /**
     * Retorna una instancia PDO configurada correctamente.
     */
    public function getConnection(): ?PDO
    {
        try {
            $this->conn = new PDO(
                "mysql:host={$this->host};dbname={$this->db_name};charset=utf8",
                $this->username,
                $this->password
            );

            // Configuración segura
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch (PDOException $exception) {
            die(json_encode([
                "error" => "Error de conexión: " . $exception->getMessage()
            ]));
        }

        return $this->conn;
    }
}
