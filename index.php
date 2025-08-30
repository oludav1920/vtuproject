<?php
require_once __DIR__ . "/vendor/autoload.php";
$uri = $_SERVER["REQUEST_URI"];
if($uri === "/register_api"){
    require "/Controller/RegisterController.php";
}
else{
    http_response_code(404);
    echo json_encode(array("status"=>"failed","response"=>"page not found"), JSON_PRETTY_PRINT);
    exit;
}

if($uri === "/login_api"){
    require "/Controller/LoginController.php";
}
else{
    http_response_code(404);
    echo json_encode(array("status"=>"failed","response"=>"page not found"), JSON_PRETTY_PRINT);
    exit;
}
?>