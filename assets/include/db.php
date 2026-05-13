<?php
class Database {
    private $host = "localhost";
    private $dbname = "leave_managment_system";
    private $username = "root";
    private $password = "";
    public function connect() {
        try {
            $pdo = new PDO("mysql:host={$this->host};dbname={$this->dbname}",$this->username,$this->password);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            return $pdo;
        } catch (PDOException $e) {
            die("Database connection failed.");
        }
    }
}
?>