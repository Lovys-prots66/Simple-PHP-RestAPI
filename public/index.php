<?php

use Dotenv\Dotenv;
use API\models\GET;

require_once '../vendor/autoload.php';

$dotenv = Dotenv::createImmutable(__DIR__, '../.env');
$dotenv->load();

use Config\Connection;

try{
    $db = Connection::getInstance();
    $con = $db->getConnection();
    $stmt = $con->query('SELECT DATABASE()');
    $dbName = $stmt->fetchColumn();

    $data = new GET();
    $allData = $data->getAll();
    echo '<pre>';
    var_dump($allData);
    echo '</pre>';
    echo "Connected to database: " . $dbName;
}catch(Exception $e){
    echo 'Connection error: ' . $e->getMessage();
    die();
}
