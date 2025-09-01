
<?php

class SecurityCheck{
    private $dbObject = null;
    private $tokenVerifyClassObject = null;

    public function __construct($dbObject,$tokenVerifyClassObject){
        $this->dbObject = $dbObject;
        $this->tokenVerifyClassObject = $tokenVerifyClassObject;
        $this->accessTokenCheck();
    }


    private function accessTokenCheck(){

        if(isset($_COOKIE['accessToken'])){
           $this->tokenVerifyClassObject->addAccessToken($_COOKIE['userId'],$_COOKIE['accessToken']);
           $flag = $this->tokenVerifyClassObject->verifyAccessToken();
            if($flag){
                $tokenGenerateClassObject = new TokenGenerate($this->dbObject,$_COOKIE['userId'],$_COOKIE['userName']);
                header("Location:../index.php");
                die();
            }
           
        }
        else{
            $this->referenceTokenCheck();
        }
    }

    private function referenceTokenCheck(){
        if(isset($_COOKIE['referenceToken'])){
            $this->tokenVerifyClassObject->addReferenceToken($_COOKIE['userId'],$_COOKIE['referenceToken']);
            $flag = $this->tokenVerifyClassObject->verifyReferenceToken();
            if($flag){
                $tokenGenerateClassObject = new TokenGenerate($this->dbObject,$_COOKIE['userId'],$_COOKIE['userName']);
                header("Location:../index.php");
                die();
            }
            
        }
    }
}