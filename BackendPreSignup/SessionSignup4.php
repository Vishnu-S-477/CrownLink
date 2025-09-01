<?php
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
if(empty($_SESSION['userId'])){
    $_SESSION['Signup1NoData'] = 'yes';
    header("Location:../FrontendAuthentication/Signup1.php");
    die();
}



$_SESSION['profileData'] = !empty($_POST['base64Url']) ? $_POST['base64Url'] : null;
$image = !empty($_FILES['profileImage']) ? $_FILES['profileImage'] :null;
$_SESSION['gender'] = !empty($_POST['gender']) ? $_POST['gender'] : null;

$_SESSION['type'] = basename($_POST['type']);
$partialName =  !empty($_POST['profileName'])?$_POST['profileName']:null;
if($partialName){
    $filter1 = preg_replace('/[^A-Za-z0-9 ]/', '',$partialName);
    $_SESSION['profileName'] = str_replace(' ','',$filter1);
}

$userId = $_SESSION['userId'];

  $filter1  = preg_replace('/[^A-Za-z0-9 ]/', '',$userId);
  $_SESSION['userIds']= str_replace(' ','',$filter1);



if($image){

    
   
    $path = __DIR__.'/../FinalUpload/';
    foreach(glob($path.'/*') as $file){
    unlink($file);
    }
    move_uploaded_file($image['tmp_name'],$path.$_SESSION['userIds'].$_SESSION['profileName'].'.'.$_SESSION['type']);
}



if($_SESSION['gender']){
    $result = json_encode([
        'status' => '200'
    ]);
    echo($result);
}
else{
    $result = json_encode([
        'status' => '400'
    ]);
    echo($result);
}





