<?php
 include 'database.php';
 include 'UrlDeliveryDriver.php';
   class InitialProfileLoader{
        private $userId = null; 
        private  $dbObject = null;
        private $profileName = null;
        private $minioUrlDriver = null;


        public function __construct($userId){
           
            $this->userId = $userId;
            $this->dbObject = DatabaseConnection::connection();
            $this->minioUrlDriver = new UrlDelivery();
            $this->getProfileName();
        }

        private function getProfileName(){
           
            $stmt = $this->dbObject->prepare("SELECT profileData FROM Authorization WHERE userId = ?");
            $stmt->bind_param("s",$this->userId);
           
            if(!($stmt->execute())){
                die("Error in Sql Execution");
            }
           
            $temp = $stmt->get_result();
            $profileUrl = $temp->fetch_assoc();
            $this->profileName = $profileUrl['profileData'];
           $this->getProfileUrl();
            
        }

        private function getProfileUrl(){
            echo($this->minioUrlDriver->getUrl($this->profileName));
        }
 }


 $flag = !empty($_POST['userId'])?true:false;

 if($flag){
    $classObject = new InitialProfileLoader($_POST['userId']);
 }
 
 