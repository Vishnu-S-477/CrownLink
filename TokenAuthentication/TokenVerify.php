<?php

class TokenVerify{
   private $dataBaseObject = null;
   private $userId = null;
   private $accessToken = null;
   private $referenceToken = null;
   private $hashAccessToken = null;
   private $hashReferenceToken = null;

   public function __construct($dbObject){
    $this->dataBaseObject = $dbObject;
   }

   public function addAccessToken($userId,$accessToken){
    $this->userId = $userId;
    $this->accessToken = $accessToken;
   }


   public function addReferenceToken($userId,$referenceToken){
    $this->userId = $userId;
    $this->referenceToken = $referenceToken;
   }

   public function verifyAccessToken(){
    $stmt =  $this->dataBaseObject->prepare("SELECT accessToken,referenceToken FROM Authorization WHERE userId = ?");
    $stmt->bind_param("s",$this->userId);
    $stmt->execute();
    $result = $stmt->get_result();
    $data = $result->fetch_assoc();
    $this->hashAccessToken = $data['accessToken'];
    $this->hashReferenceToken = $data['referenceToken'];
    $verifyAccessToken = password_verify($this->accessToken,$this->hashAccessToken);
        if($verifyAccessToken){
            return true;
        }
        else{
            return false;
        }
   }

   public function verifyReferenceToken(){
        $stmt =  $this->dataBaseObject->prepare("SELECT referenceToken FROM Authorization WHERE userId = ?");
        $stmt->bind_param("s",$this->userId);
        $stmt->execute();
        $result = $stmt->get_result();
        $data = $result->fetch_assoc();
        $this->hashReferenceToken = $data['referenceToken'];
        $verifyReferenceToken = password_verify($this->referenceToken,$this->hashReferenceToken);
    
         if($verifyReferenceToken){
             return true;
         }
         else{
             return false;
         }
    }

}