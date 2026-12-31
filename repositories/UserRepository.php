<?php
declare(strict_types=1);

class UserRepository{
 //fields
 private PDO $pdo;
 //ctr
 public function __construct(Database $db) {
    $this->pdo = $db->getConnection();

 }

    
}