<?php

class API_CONTROL{
    private $dbObject = null;


    public function __construct(){
        $this->dbObject = DatabaseConnection::connection();
        
    }

    public function verifyUser(){
        
        $accessTokenFlag = !empty($_COOKIE['accessToken'])?true:false;
        $userIdFlag = !empty($_COOKIE['userId'])?true:false;

        if(!($accessTokenFlag && $userIdFlag)){
            return false;
        }

        $accessToken = $_COOKIE['accessToken'];
        $userId = $_COOKIE['userId'];

        

        $stmt  = $this->dbObject->prepare("SELECT accessToken FROM Authorization WHERE userId = ?");
        $stmt->bind_param("s",$userId);
        $stmt->execute();
        $temp = $stmt->get_result();
        $temp2 = $temp->fetch_assoc();
        $dbAccessTopken = $temp2['accessToken'];
        if(password_verify($accessToken,$dbAccessTopken)){
            return true;
        }
        else{
            setcookie("userId","",time() - 5600,"/",".crownlink.selfmade.technology",true,true);
            setcookie("userName","",time() - 5600,"/",".crownlink.selfmade.technology",true,true);
            setcookie("accessToken","",time() - 5600,"/",".crownlink.selfmade.technology",true,true);
            setcookie("referenceToken","",time() - 5600,"/",".crownlink.selfmade.technology",true,true);
            return false;
        }
    }
}

