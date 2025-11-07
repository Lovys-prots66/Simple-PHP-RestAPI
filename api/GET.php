<?php

// header("");

namespace API\models;

use Config\Connection;

class GET extends Connection{
    
    public $data;
    private $connexion; 

    public function __construct(){
        $this->connexion = Connection::getInstance()->getConnection();
    }

    public function getAll(){
        $stmt = $this->connexion
        ->prepare("SELECT 
        a.id,
        CONCAT(a.first_name, ' ', a.last_name) as name,
        a.email,
        a.birthdate,
        a.adress,
        a.added as added_at,
        p.id,
        p.text,
        p.added_at,
        p.likes,
        p.dislikes,
        p.category
        FROM authors a
        INNER JOIN posts p
        ON a.id = p.author_id;
        ");
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function formattedData(){
        //
    }
}