<?php
session_start();
$temp = file_get_contents('php://input');
$data = json_decode($temp,true);


$_SESSION['firstName'] = !empty($data['firstName']) ? $data['firstName'] : "";
$_SESSION['lastName'] = !empty($data['lastName']) ? $data['lastName'] : "";
$_SESSION['userId'] = !empty($data['userId']) ? $data['userId'] : "";

$response = null;


if($_SESSION['firstName'] && $_SESSION['lastName'] && $_SESSION['userId']){
  $response = json_encode([
    'status' => '200'
]);
}
else{
  $response = json_encode([
    'status' => '400'
]);
}

echo($response);