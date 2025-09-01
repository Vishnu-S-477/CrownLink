<?php

class TokenGenerate{
   private $userId = null;
   private $userName = null;
   private $databaseObject = null;
   private $accessToken = null;
   private $hashedAccessToken = null;
   private $referenceToken = null;
   private $hashedReferenceToken = null;

    public function  __construct($dbObject,$userId,$userName){
        $this->userId = $userId;
        $this->userName = $userName;
        $this->databaseObject = $dbObject;
        $this->generateAccessToken();
        $this->generateReferenceToken();
        $this->tokenToCookie();
        $this->tokenToDatabase();
    }

    private function generateAccessToken(){
        $this->accessToken = bin2hex(random_bytes(30));
        $this->hashedAccessToken = password_hash($this->accessToken,PASSWORD_DEFAULT);
    }

    private function generateReferenceToken(){
        $this->referenceToken = bin2hex(random_bytes(30));
        $this->hashedReferenceToken = password_hash($this->referenceToken,PASSWORD_DEFAULT);
    }
    
    private function tokenToCookie(){
        setcookie("userId",$this->userId,time()+(86400*7),"/","",true,true);
        setcookie("userName",$this->userName,time()+(86400*7),"/","",true,true);
        setcookie("accessToken",$this->accessToken,time()+(7200),"/","",true,true);
        setcookie("referenceToken",$this->referenceToken,time()+(86400*7),"/","",true,true);
    }
    private function tokenToDatabase(){
       $stmt_object =  $this->databaseObject->prepare("UPDATE Authorization SET referenceToken = ?,accessToken = ? WHERE userId = ?");
       $stmt_object->bind_param("sss",$this->hashedReferenceToken,$this->hashedAccessToken,$this->userId);
       $stmt_object->execute();
    }
}
