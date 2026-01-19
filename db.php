<?php

$dbhost = "localhost";
$dbname = "php_test_db";
$dbuser = "root";
$dbpass = "";
$charset = "utf8mb4";

$dsn = "mysql:host=$dbhost;dbname=$dbname;charset=$charset";

$options = [ 
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false
];

try{ 
    $conn = new PDO($dsn, $dbuser, $dbpass, $options);
}catch(PDOException $e){
    http_response_code(500);
    echo json_encode(["message"=> "Connection failed".$e->getMessage()]);
};
