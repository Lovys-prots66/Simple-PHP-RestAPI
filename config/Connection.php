<?php

namespace Config;

class Connection{
    private static ?Connection $instance = null;
    private $connection;

    private function __construct(){
        $user_name     = $_ENV['DB_USER'];
        $user_password = $_ENV['DB_PASS'] ?? '';
        $user_host     = $_ENV['DB_HOST'] ?? 'localhost';
        $user_db       = $_ENV['DB_NAME'];

        
        $dns = "mysql:host=".$user_host.";dbname=".$user_db;
        try{
            $this->connection = new \PDO($dns, $user_name, $user_password, [
                \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
                \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
                \PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        }catch(\PDOException $e){
            echo 'Something went wrong; Message: ' . $e->getMessage();
            die();
        }
    }

    
        public static function getInstance(){
            if(self::$instance === null){
                self::$instance = new self();
            }
            return self::$instance;
        }

        // private function __clone(){}
        // private function __wakeup(){}

        
        public function getConnection(){
            return $this->connection;
        }

        // public function closeConnection(){
        //     self::$instance = null;
        // }

        // public function __destruct(){
        //     $this->closeConnection();
        // }
    }

    
