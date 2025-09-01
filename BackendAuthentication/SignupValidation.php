<?php
session_start();

include '../database.php';
error_reporting(E_ERROR | E_PARSE);
error_reporting(E_ERROR | E_PARSE | E_CORE_ERROR | E_COMPILE_ERROR);
ini_set('display_errors', 0);

class SignupValidation{
    public $databaseObject = null;

   public  function __construct($dbObject){
     $this->databaseObject = $dbObject;
    }

    public function userIdCheck($variable){
       $stmt =  $this->databaseObject->prepare("SELECT userId FROM Authorization WHERE userId = ?");
       $stmt->bind_param("s",$variable);
       $stmt->execute();
       $temp = $stmt->get_result();
       $result = $temp->fetch_assoc();
       $stmt->close();
       if($result){
       $display = 'userIdExist';
        return 'userIdExist';
       }
       else{
        $display = 'userIdNotExist';
        return 'userIdNotExist';
       }
    }

    public function mobileNumberCheck($variable){
        $stmt =  $this->databaseObject->prepare("SELECT mobileNumber FROM Authorization WHERE mobileNumber = ?");
        $stmt->bind_param("s",$variable);
        $stmt->execute();
        $temp = $stmt->get_result();
        $result = $temp->fetch_assoc();
        $stmt->close();
        if($result){
         return 'mobileNumberExist';
        }
        else{
            return 'mobileNumberNotExist';
        }
     }
     public function emailIdCheck($variable){
        $stmt =  $this->databaseObject->prepare("SELECT emailId FROM Authorization WHERE emailId = ?");
        $stmt->bind_param("s",$variable);
        $stmt->execute();
        $temp = $stmt->get_result();
        $result = $temp->fetch_assoc();
        $stmt->close();
        if($result){
         return 'emailIdExist';
        }
        else{
         return 'emailIdNotExist';
        }
     }
}

$databaseObject = DatabaseConnection::connection();



$classObject = new SignupValidation($databaseObject);

$fetchRequest = !empty(file_get_contents('php://input')) ? file_get_contents('php://input') :null;

$fetchObject = !empty(file_get_contents('php://input')) ?json_decode($fetchRequest,true) : null;

if($fetchObject){
    if($fetchObject['userId']){
       $result =  $classObject->userIdCheck($fetchObject['userId']);
       echo($result);
    }
    else if($fetchObject['mobileNumber']){
     $result =    $classObject->mobileNumberCheck($fetchObject['mobileNumber']);
     echo($result);
    }
    else if($fetchObject['emailId']){
     $result =    $classObject->emailIdCheck($fetchObject['emailId']);
     echo($result);
    }
}




