<?php


include 'SignupValidation.php';
include '../uploadToMinio.php';

$minioClassObject = new uploadToMinio();




$name = $_SESSION['firstName'].' '.$_SESSION['lastName'];

$userId = $_SESSION['userId'];

if($classObject->userIdCheck($userId) == 'userIdExist'){
    $_SESSION['userIdExist'] = 'yes';
}

if(!empty($_SESSION['userIdExist'])){
    header("Location:../FrontendAuthentication/Signup1.php");
    die();
}


$mobileNumber = $_SESSION['mobileNumber'];

$emailId = $_SESSION['emailId'];

$dob  = $_SESSION['dob'];






if($classObject->mobileNumberCheck($mobileNumber) == 'mobileNumberExist'){
    $_SESSION['mobileNumberExist'] = 'yes';
}

if($classObject->emailIdCheck($emailId) == 'emailIdExist'){
    $_SESSION['emailIdExist'] = 'yes';
}

if(!empty($_SESSION['mobileNumberExist']) || !empty($_SESSION['emailIdExist'])){
    header("Location:../FrontendAuthentication/Signup3.php");
    die();
}

$gender = $_SESSION['gender'];



if(!empty($_SESSION['profileName'])){

    $path = __DIR__.'/../FinalUpload/';
    foreach(glob($path.'*') as $file){
        $minioClassObject->setPath($file);
        unlink($file);
    }
}



  

  $profileData = !empty($_SESSION['profileName'])?$_SESSION['profileName']:null;

  $profileData = !empty($profileData)?$_SESSION['userIds'].$profileData.'.'.$_SESSION['type']:'profile.png';


$hashPassword = password_hash($_SESSION['firstPassword'],PASSWORD_DEFAULT);

$stmt = $databaseObject->prepare("INSERT INTO Authorization (emailId,mobileNumber,userId,userName,DOB,Gender,profileData,password) VALUES(?,?,?,?,?,?,?,?)");

$stmt->bind_param("ssssssss",$emailId,$mobileNumber,$userId,$name,$dob,$gender,$profileData,$hashPassword);

$databaseAcknow =  $stmt->execute();

$stmt->close();



if($databaseAcknow){
   session_unset();
}

include '../TokenAuthentication/TokenGenerate.php';
$tokenObject = new TokenGenerate($databaseObject,$userId,$name);
header("Location:../index.php");



