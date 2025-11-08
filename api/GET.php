<?php

// header("");

namespace API\models;

use Config\Connection;
use PhpParser\PrettyPrinter;

class GET extends Connection{
    
    public $data;
    private $connexion; 

    public function __construct(){
        $this->connexion = Connection::getInstance()->getConnection();
    }

    public function getAll(){
        $stmt = $this->connexion
        ->prepare("SELECT 
        a.id as author_id,
        CONCAT(a.first_name, ' ', a.last_name) as name,
        a.email,
        a.birthdate,
        a.adress,
        a.added as author_added_at,
        p.id as post_id,
        p.text,
        p.added_at as post_added_at,
        p.likes,
        p.dislikes,
        p.category
        FROM authors a
        INNER JOIN posts p
        ON a.id = p.author_id
        ORDER BY a.id ASC;");
        $stmt->execute();
        
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function formattedData(){

        $data = [];
        $rows = $this->getAll();

        foreach($rows as $row){

            $aid = (int)($row["author_id"] ?? 0);

            if($aid === 0){
                continue;
            }

            if(!isset($data[$aid])){
                $data[$aid] = [
                    'id' => $aid,
                    'name' => $row['name'],
                    'email' => $row['email'],
                    'birthday' => $row['birthdate'],
                    'address' => $row['adress'],
                    'added_at' => $row['author_added_at'],
                    'posts' => []
                ];
            }

            $data[$aid]['posts'][] = [
                'id' => $row["post_id"],
                'content' => html_entity_decode($row["text"]),
                'added_at' => $row["post_added_at"],
                'category' => $row['category'],
                'statistics' => [
                    'likes' => $row["likes"],
                    'dislikes' => $row["dislikes"]
                ]
            ];
        }

        print_r(json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }
}