<?php
class Database {
    private $host = "localhost";
    private $db_name = "boutique_mode";
    private $username = "exode";
    private $password = "passer";
    public $conn;
    
    public function getConnection() {
        $this->conn = null;
        try {
            // D'abord se connecter sans base de données pour pouvoir la créer
            $this->conn = new PDO(
                "mysql:host=" . $this->host, 
                $this->username, 
                $this->password
            );
            $this->conn->exec("set names utf8");
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            // Créer la base de données si elle n'existe pas
            $this->conn->exec("CREATE DATABASE IF NOT EXISTS " . $this->db_name);
            
            // Maintenant se connecter à la base de données
            $this->conn->exec("USE " . $this->db_name);
            
        } catch(PDOException $exception) {
            echo "❌ Erreur de connexion à la base de données: " . $exception->getMessage() . "<br>";
            return null;
        }
        return $this->conn;
    }
}
?>
