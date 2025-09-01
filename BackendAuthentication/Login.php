<?php
session_start();

include '../database.php';
include '../TokenAuthentication/TokenGenerate.php';
$temp = !empty(file_get_contents('php://input')) ? file_get_contents('php://input') : null;
$data = !empty($temp) ? json_decode($temp,true) : null;



if(!empty($temp)){
    $input = $data['identifier'];
    $_SESSION['identifiers'] = $data['identifier'];
    $emailRegex = "/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/";
    if(preg_match($emailRegex,$input)){
        $_SESSION['emailId'] = $input;
    }
    else if(strlen($input) == 10){
        $_SESSION['mobileNumber'] = $input;
    }
    else{
        $_SESSION['userId'] = $input;
    }

     $_SESSION['password'] =$data['password'];
   
    if((!empty($_SESSION['mobileNumber']) || !empty($_SESSION['emailId']) || !empty($_SESSION['userId'])) && !empty($_SESSION['password'])){
        $response = json_encode(
            [
                'status' => '200'
            ]
        );
    
        echo($response);
        die();
    }
    else{
        $response = json_encode(
            [
                'status' => '400'
            ]
        );
    
        echo($response);
        die();
    }
        
}

if(!(!empty($_SESSION['mobileNumber']) || !empty($_SESSION['emailId']) || !empty($_SESSION['userId']) )){
    $_SESSION['inputNotFound'] = 'yes';
    header("Location:../FrontendAuthentication/Login.php");
    die();
}

if(empty($_SESSION['password'])){
    $_SESSION['passwordNotFound'] = 'yes';
    header("Location:../FrontendAuthentication/Login.php");
    die();
}





$databaseObject = DatabaseConnection::connection();



if(!empty($_SESSION['emailId'])){
  $type = 'emailId';
  loginConfirm($_SESSION['emailId'],$type);    
}
else if(!empty($_SESSION['mobileNumber'])){
   $type = 'mobileNumber';
   loginConfirm($_SESSION['mobileNumber'],$type);   
}
else{
    $type = 'userId';
    loginConfirm($_SESSION['userId'],$type);   
}

function loginConfirm($input,$type){
   global $databaseObject;
    $sql_stmt = $databaseObject->prepare("SELECT * FROM Authorization WHERE $type = ?");
    $sql_stmt->bind_param("s",$input);
    $sql_stmt->execute();
    $resultObject = $sql_stmt->get_result();
    $sql_stmt->close();
    $result = $resultObject->fetch_assoc();
    $serverResponse = $result["$type"];
    if(!(!empty($serverResponse))){
        $_SESSION["Invalid$type"] = 'yes';
        header("Location:../FrontendAuthentication/Login.php");
        
    }
    $password = $_SESSION['password'];
    $hashPassword = $result['password'];
    $databaseEmailId = $result['emailId'];
    $databaseUserId = $result['userId'];
    $databaseUserName = $result['userName'];
    $passwordMatch = password_verify($password,$hashPassword);
    if($passwordMatch){
        session_unset();
        $tokenObject = new TokenGenerate($databaseObject,$databaseUserId,$databaseUserName);
        header("Location:../index.php");
        die();
    }
    else{
        $_SESSION['incorrectPassword'] = 'yes';
        $_SESSION['identifiers'] = $_SESSION['identifiers'];
        $_SESSION['wrongPassword'] = $_SESSION['password'];
        header("Location:../FrontendAuthentication/Login.php");
        die();
    }
    die();
}


