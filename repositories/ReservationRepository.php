<?php

class ReservationRepository{
    private PDO $pdo;


    public function __construct(Database $db) 
    {
    $this->pdo = $db->getConnection();
    }

}