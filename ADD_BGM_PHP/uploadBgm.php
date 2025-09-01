<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include '../database.php';
include '../uploadToMinio.php';
include '../removeMinioData.php';
include '../API_CONTROL/API_CONTROL.php';
class UploadBGM{

    public $path = __DIR__.'/../ADD_BGM/';
    public $data = null;
    public $userId = null;
    public $contentType = null;
    public $contentId = null;
    public $operationType = null;
    public $finalPath = null;
    public $bgmId = null;
    public $extension = null;

    public function __construct($contentType,$contentId,$data,$extension,$userId,$operationType,$bgmId){
        $API_OBJECT = new API_CONTROL();
        if(!($API_OBJECT->verifyUser())){
          die('Bad_Request');
        }
        $this->userId = $userId;
        $this->contentType = $contentType;
        $this->contentId = $contentId;
        $this->data = $data;
        $this->operationType = $operationType;
        $this->extension = $extension;
        $this->bgmId = $bgmId;
        $this->decisionMaker();
    }

    private function decisionMaker(){
        if($this->operationType == 'add'){
            $this->receiveBGM();
        }
        else{
            $this->removeBGM();
        }
    }

    private function receiveBGM(){

       $tail = ($this->extension == 'mpeg')?'mp3':'txt';
        $temp = preg_replace('/[^A-Za-z0-9 ]/', '',$this->userId.$this->data['name']);
        $temp1 = str_replace(' ','',$temp);
        $this->bgmId = $temp1.'.'.$tail;
        $this->finalPath = $this->path.$this->bgmId;
        if(!(move_uploaded_file($this->data['tmp_name'],$this->finalPath))){
            echo('errorz');
            die();
        }
        else{
            $this->uploadToMinio();
        }
    }

    private function uploadToMinio(){
       $minioObject = new UploadToMinio();
       if(!($minioObject->setPath($this->finalPath))){
        die('error');
       }
       else{
        $this->uploadToDatabase();
       }
    }

    private function uploadToDatabase(){
       
    $dbObject = DatabaseConnection::connection();
       $sqlStmt = ($this->contentType == 'post')?$dbObject->prepare("UPDATE CrownLink_Post SET bgmId = ? WHERE postId = ?"):$dbObject->prepare("UPDATE CrownLink_Post_Collection SET bgmId = ? WHERE postCollectionId = ?");
         $sqlStmt->bind_param('ss',$this->bgmId,$this->contentId);
            if($sqlStmt->execute()){
                echo($this->bgmId);
            }
            else{
                echo('error');
            }
    }



    private function removeBGM(){
       $this->removeMinioData();
    }

    private function removeMinioData(){
     $minioObject = new RemoveMinioData();
     if(!($minioObject->removeData($this->bgmId))){
        echo("Error In Removing Minio Data");
     }
     else{
        $this->removeFromDataBase();
     }
    }

    private function removeFromDataBase(){
       $empty = null;
       $dbObject = DatabaseConnection::connection();
       $sqlStmt = ($this->contentType == 'post')?$dbObject->prepare("UPDATE CrownLink_Post SET bgmId = ? WHERE bgmId = ?"):$dbObject->prepare("UPDATE CrownLink_Post_Collection SET bgmId = ? WHERE bgmId = ?");
       $sqlStmt->bind_param("ss",$empty,$this->bgmId);
       if($sqlStmt->execute()){
        echo("success");
       }
       else{
        echo("Error in removing Database");
       }
    }






}

$flag = $_POST['contentId'];
if(!empty($flag)){
    $data = !empty($_FILES['data'])?$_FILES['data']:null;
    $extension = !empty($_POST['extension'])?$_POST['extension']:null;
    $bgmId = !empty($_POST['bgmId'])?$_POST['bgmId']:null;
$classObject = new UploadBGM($_POST['contentType'],$_POST['contentId'],$data,$extension,$_POST['userId'],$_POST['operationType'],$bgmId);
}