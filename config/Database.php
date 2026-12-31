<?php

class Database {
// fields
    private ?PDO $pdo = null;
    private string $host ;
    private string $user ;
    private string $pass ;
    private string $name ;

// cnt
public function __construct() {
    $this->host = getenv("DB_HOST");
    $this-> user=getenv("DB_USER");
    $this->pass = getenv("DB_PASS");
    $this->name=getenv("DB_NAME");
}


// methodes
public function getConnection():PDO {

    if( $this->pdo === null ) {
        $dns = "mysql:host={$this->host};dbname={$this->name};charset=utf8mb4";
        $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];
            try {
                $this->pdo = new PDO( $dns, $this->user, $this->pass, $options );

            } catch (PDOException $e) {
                die('Erreur de connexion à la base de données : ' . htmlspecialchars($e->getMessage()));
            }
    }
return $this->pdo;
}




}