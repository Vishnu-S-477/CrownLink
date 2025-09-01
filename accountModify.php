<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
include 'database.php';
include 'uploadToMinio.php';
include  'RemoveServerData.php';


class AccountModify{
    private $userName = null;
    private $userId = null;
    private $pastUserId = null;
    private $pastUserName = null;
    private $profileImage = null;
    private $dbObject = null;
    private $profileDataExtension = null;
    private $minioObject = null;

    public function __construct($userId,$userName,$pastUserId,$pastUserName,$profileImage,$profileDataExtension){
        $this->userId = $userId;
        $this->userName = $userName;
        $this->pastUserId = $pastUserId;
        $this->pastUserName = $pastUserName;
        $this->profileImage = $profileImage;
        $this->profileDataExtension = $profileDataExtension;
        $this->dbObject = DatabaseConnection::connection();
        $this->makeDecision();
    }

    private function makeDecision(){
    if($this->pastUserName != $this->userName){
        $this->changeUserName();
    }
    if($this->pastUserId != $this->userId){
        $this->changeUserId();
    }
    if(!empty($this->profileImage)){
        $this->setProfile();
    }
    }

    private function changeUserName(){
        $sqlStmt = $this->dbObject->prepare("UPDATE Authorization SET userName = ? WHERE userId = ?");
        $sqlStmt->bind_param("ss",$this->userName,$this->pastUserId);
        if($sqlStmt->execute()){
            $this->setCookieValue('userName',$this->userName);
        }
        else{
            die("Error In Change UserName");
        }
    }

    private function setCookieValue($userType,$value){
        setcookie("$userType",$value,time()+(86400*7),"/",".crownlink.selfmade.technology",true,true);
    }

    private function changeUserId(){
        $sqlStmt = $this->dbObject->prepare("UPDATE Authorization SET userId = ? WHERE userId = ? ");
        $sqlStmt->bind_param("ss",$this->userId,$this->pastUserId);
        $sqlStmt->execute();
        unset($sqlStmt);

        $sqlStmt = $this->dbObject->prepare("UPDATE CrownLink_Post SET userId = ? WHERE userId = ? ");
        $sqlStmt->bind_param("ss",$this->userId,$this->pastUserId);
        $sqlStmt->execute();
        unset($sqlStmt);

        $sqlStmt = $this->dbObject->prepare("UPDATE CrownLink_Post_Collection SET userId = ? WHERE userId = ? ");
        $sqlStmt->bind_param("ss",$this->userId,$this->pastUserId);
        $sqlStmt->execute();
        unset($sqlStmt);


        $sqlStmt = $this->dbObject->prepare("UPDATE CrownLink_Post_Collection_Like SET likedUserId = ? WHERE likedUserId = ? ");
        $sqlStmt->bind_param("ss",$this->userId,$this->pastUserId);
        $sqlStmt->execute();
        unset($sqlStmt);

        $sqlStmt = $this->dbObject->prepare("UPDATE CrownLink_Post_Like SET likedUserId = ? WHERE likedUserId = ? ");
        $sqlStmt->bind_param("ss",$this->userId,$this->pastUserId);
        $sqlStmt->execute();
        unset($sqlStmt);

        $sqlStmt = $this->dbObject->prepare("UPDATE CrownLink_Reels SET userId = ? WHERE userId = ? ");
        $sqlStmt->bind_param("ss",$this->userId,$this->pastUserId);
        $sqlStmt->execute();
        unset($sqlStmt);

        $sqlStmt = $this->dbObject->prepare("UPDATE CrownLink_Reels_Like SET likedUserId = ? WHERE likedUserId = ? ");
        $sqlStmt->bind_param("ss",$this->userId,$this->pastUserId);
        $sqlStmt->execute();
        unset($sqlStmt);

        $sqlStmt = $this->dbObject->prepare("UPDATE CrownLink_Save_Post SET clientUserId = ? WHERE clientUserId = ? ");
        $sqlStmt->bind_param("ss",$this->userId,$this->pastUserId);
        $sqlStmt->execute();
        unset($sqlStmt);

        $sqlStmt = $this->dbObject->prepare("UPDATE CrownLink_Save_PostCollection SET clientUserId = ? WHERE clientUserId = ? ");
        $sqlStmt->bind_param("ss",$this->userId,$this->pastUserId);
        $sqlStmt->execute();
        unset($sqlStmt);

        $sqlStmt = $this->dbObject->prepare("UPDATE CrownLink_Save_Reels SET clientUserId = ? WHERE clientUserId = ? ");
        $sqlStmt->bind_param("ss",$this->userId,$this->pastUserId);
        $sqlStmt->execute();
        unset($sqlStmt);

        $sqlStmt = $this->dbObject->prepare("UPDATE CrownLink_Reels_Comment SET user_id = ? WHERE user_id = ? ");
        $sqlStmt->bind_param("ss",$this->userId,$this->pastUserId);
        $sqlStmt->execute();
        unset($sqlStmt);

        $sqlStmt = $this->dbObject->prepare("UPDATE CrownLink_Post_Comment SET user_id = ? WHERE user_id = ? ");
        $sqlStmt->bind_param("ss",$this->userId,$this->pastUserId);
        $sqlStmt->execute();
        unset($sqlStmt);

        $sqlStmt = $this->dbObject->prepare("UPDATE CrownLink_Post_Collection_Comment SET user_id = ? WHERE user_id = ? ");
        $sqlStmt->bind_param("ss",$this->userId,$this->pastUserId);
        $sqlStmt->execute();
        unset($sqlStmt);

        $this->setCookieValue('userId',$this->userId);
    }

    private function setProfile(){
        $this->minioObject = new UploadToMinio();
        $path = __DIR__.'/FinalUpload/';
        $data = $this->profileImage;
        $temp = str_replace(' ','',$this->userId.$this->profileImage['name']);
        $temp2 = preg_replace('/[^A-Za-z0-9 ]/', '',$temp);
        $profileName = $temp2.'.'.basename($this->profileDataExtension);
        $finalPath = $path.$profileName;
        if(!(move_uploaded_file($data['tmp_name'],$finalPath))){
            echo($this->profileImage['name']);
            echo("<br>");
            echo($this->profileDataExtension);
            echo("<br>");
            echo( $profileName);
            echo("<br>");
            echo( $finalPath);
          die('error in upload file');
        }
        else{
            foreach(glob($path.'/*') as $file){
                $temp = str_replace(' ','',$this->userId);
                $temp2 = preg_replace('/[^A-Za-z0-9 ]/', '',$temp);
                if(preg_match("/^$temp2/",basename($file))){
                   if(!( $this->minioObject->setPath($file))){
                    die('Error In Upload To Minio');
                   }
                   else{
                    $stmt = $this->dbObject->prepare("UPDATE Authorization SET profileData = ? WHERE userId = ?");
                    $stmt->bind_param("ss",$profileName,$this->userId);
                    if($stmt->execute()){
                        echo("Success");
                    }
                    else{
                        die("Error in Database Store");
                    }
                   }
                   }
            }
        }
        
    }

    public function __destruct(){
        new Destroyer($this->userId);
    }

}



















































$flag = $_POST['userId'];

$profileImage = !empty($_FILES['profileData'])?$_FILES['profileData']:null;
$profileImageExtension = !empty($_POST['profileDataExtension'])?$_POST['profileDataExtension']:null;

if(!empty($flag)){
    $classObject = new AccountModify($_POST['userId'],$_POST['userName'],$_POST['pastUserId'],$_POST['pastUserName'],$profileImage,$profileImageExtension);
}
