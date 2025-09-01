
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
            }
            else{
                header("Location:FrontendAuthentication/Login.php");
              // header("Location:index1.html");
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
            }
            else{
                header("Location:../FrontendAuthentication/Login.php");
               // header("Location:index2.html");
                die();
            }
        }
        else{
            header("Location:../FrontendAuthentication/Login.php");
          // header("Location:index3.html");
            die();
        }
    }
}