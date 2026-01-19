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

if(empty($data->role) || empty($data->email) || empty($data->password)){ 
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
} 
 elseif ($data->role === "admin") {
    $table = 'admin';
}else {
   echo json_encode(['error'=> 'Invalid role']);
   exit;
}


require "db.php";

try{ 
    $sql = "SELECT * FROM $table WHERE email=:email LIMIT 1";
    $stmt = $conn->prepare($sql);
    $stmt->bindValue(":email", $data->email, PDO::PARAM_STR);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if(password_verify($data->password, $user["password"])) {
        $data->email = $user["email"];
        $data->password = $user["password"];
    http_response_code(200);
    echo json_encode(["message"=> "Successfully logged in","href" => $table . ".php"]);
    }else{ 
        http_response_code(401);
        echo json_encode(["error"=> "Invalid password"]);
    }
    }
catch(Exception $e){
    http_response_code(500);
    echo json_encode(["error"=> "Server error:". $e->getMessage()]);
}


