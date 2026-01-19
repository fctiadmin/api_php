<?php 
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-Width");


if($_SERVER["REQUEST_METHOD"] === "OPTIONS"){ 
    http_response_code(200);
    exit();
}

if($_SERVER["REQUEST_METHOD"] !== "POST"){
    http_response_code(405);
    echo json_encode(["error" => "Wrong Method! Try again..."]);
    exit;
}

$data = json_decode(file_get_contents("php://input"));

if(empty($data->role) ||empty($data->name) || empty($data->email) || empty($data->password)){ 
    http_response_code(400);
    echo json_encode(["error"=> "Please input all input fields and try again"]);
    exit;
}

if ($data->role === "student") {
    $table = 'students';
} elseif ($data->role === "parent") {
    $table = 'parents';
} elseif ($data->role === "teacher") {
    $table = 'teachers';
} else {
   echo json_encode(['error'=> 'Invalid role']);
   exit;
}


require "db.php";

try{ 
    $sql = "INSERT INTO $table (name, email, password) VALUES (:name, :email, :password)";
    $stmt = $conn->prepare($sql);
    $stmt->bindValue(":name", $data->name, PDO::PARAM_STR);
    $stmt->bindValue(":email", $data->email, PDO::PARAM_STR);
    $hassPassword = password_hash($data->password, PASSWORD_DEFAULT);
    $stmt->bindValue(":password", $hassPassword, PDO::PARAM_STR);
    $stmt->execute();
    http_response_code(200);
    echo json_encode(["message"=> "Successfully data was sent"]);
    }
catch(Exception $e){
    http_response_code(500);
    echo json_encode(["error"=> "Server error:". $e->getMessage()]);
}


