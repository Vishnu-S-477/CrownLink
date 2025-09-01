<?php
session_start();

$temp = file_get_contents('php://input');

$data = json_decode($temp,true);

$_SESSION['mobileNumber'] = !empty($data['mobileNumber']) ? $data['mobileNumber'] : '';

$_SESSION['emailId'] = !empty($data['emailId']) ? $data['emailId'] : '';

$_SESSION['dob'] = !empty($data['dob']) ? $data['dob'] : '';

if($_SESSION['mobileNumber'] && $_SESSION['emailId'] && $_SESSION['dob']){
    $result = json_encode([
        'status'=>'200'
    ]);
    echo($result);
}
else{
    $result = json_encode([
        'status'=>'400'
    ]);
    echo($result);
}