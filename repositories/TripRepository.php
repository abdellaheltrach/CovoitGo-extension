<?php


class TripRepository{
    private PDO $pdo;
    
    public function __construct(database $db)
    {
        $this-> pdo = $db->getConnection();
    }
}