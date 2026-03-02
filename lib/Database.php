<?php
namespace Sergiogomez\Lib;

use mysqli;

class Database
{
    private $host = 'localhost';
    private $user = 'DAW2'; 
    private $password = 'Java3032'; 
    private $dbname = 'tareas_app';
    private $conn;

    // Constructor que establece la conexión a la base de datos
    public function __construct()
    {
        $this->conectar();
    }

    // Método para establecer la conexión
    private function conectar()
    {
        $this->conn = new mysqli($this->host, $this->user, $this->password, $this->dbname);

        if ($this->conn->connect_error) {
            die("Error de conexión: " . $this->conn->connect_error);
        }
    }

    // Método para cerrar la conexión
    public function cerrarConexion()
    {
        if ($this->conn) {
            $this->conn->close();
        }
    }

    // Método genérico para ejecutar sentencias SQL con parámetros
    public function ejecutarSentencia($query, $params = [])
    {
        $stmt = $this->conn->prepare($query);
        if (!$stmt) {
            die("Error en la preparación de la consulta: " . $this->conn->error);
        }

        if (!empty($params)) {
            // Dinámicamente generar los tipos para bind_param
            $types = str_repeat('s', count($params));
            $stmt->bind_param($types, ...$params);
        }

        $stmt->execute();

        // Si es una consulta SELECT, devolver resultados
        if (strpos($query, 'SELECT') === 0) {
            $result = $stmt->get_result();
            $data = $result->fetch_all(MYSQLI_ASSOC);
            $stmt->close();
            return $data;
        }

        // Si es una consulta de tipo INSERT/UPDATE/DELETE, devolver filas afectadas
        $affectedRows = $stmt->affected_rows;
        $stmt->close();
        return $affectedRows;
    }

    // Cerrar la conexión automáticamente
    public function __destruct()
    {
        $this->cerrarConexion();
    }
}


?>
