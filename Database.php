<?php

require_once 'config.php';
class Database
{
    private static ?Database $instance = null;
    private PDO $conn;

    /**
     * Constructor privado, se llama desde getInstance, para que no se creen varias isntancias
     * @throws PDOException no tratamos quíe errores de conexión, los capturamos en el código que llama a getInstance, para mostrar un mensaje de error al usuario o tomar otras medidas si la conexión falla
     */
    private function __construct()
    {
      
            $dns = "pgsql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME; //ponemos solo la parte de la conexión, el usuario y la contraseña se pasan como parámetros separados para evitar problemas de seguridad
            $this->conn = new PDO($dns, DB_USER, DB_PASS);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // Configura el modo de error para que lance excepciones
      
    }

    /**
     * Esto se ejecuta primero, sustituye al constructor
     * @throws PDOException
     */
    public static function getInstance(): Database
    {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    // Método para obtener la conexión PDO
    public function getConnection(): PDO
    {
        return $this->conn;
    }
}
