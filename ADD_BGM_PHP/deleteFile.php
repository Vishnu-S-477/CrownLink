<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);



include '../removeMinioData.php';
include '../database.php';
include '../API_CONTROL/API_CONTROL.php';

class DeleteFiles{
    private $contentId = null;
    private $contentType = null;
    private $bgmId = null;
    private $dbObject = null;
    private $minioObject = null;

    public function __construct($contentId,$contentType,$bgmId){
        $API_OBJECT = new API_CONTROL();
        if(!($API_OBJECT->verifyUser())){
          die('Bad_Request');
        }
        $this->contentId = $contentId;
        $this->contentType = $contentType;
        $this->bgmId = $bgmId;
        $this->dbObject = DatabaseConnection::connection();
        $this->minioObject = new RemoveMinioData();
        $this->decisionMake();
    }

    private function decisionMake(){
        switch($this->contentType){
            case 'post':{
                $this->removePost();
                $this->removeFromDatabase();
                break;
            }
            case 'postCollection':{
                $this->removePostCollection();
                $this->removeFromDatabase();
                break;
            }
            default:{
                $this->removeReels();
                $this->removeFromDatabase();
                break;
            }
           
        }
    }




    private function removePost(){

        if($this->bgmId){
            if(!($this->minioObject->removeData($this->bgmId))){
                die('error0.1');
            }
        }
        if(!($this->minioObject->removeData($this->contentId))){
            echo($this->contentId);
            die('error1.1');
        }
    }


    private function removePostCollection(){
        if($this->bgmId){
            if(!($this->minioObject->removeData($this->bgmId))){
                die('error0.2');
            }
        }
      
       $sqlStmt =  $this->dbObject->prepare("SELECT postId FROM CrownLink_Post_Collection WHERE postCollectionId = ?");
       $sqlStmt->bind_param("s",$this->contentId);
       $sqlStmt->execute();
       $temp =  $sqlStmt->get_result();
       while($temp1 = $temp->fetch_assoc()){
       if(!($this->minioObject->removeData($temp1['postId']))){
        echo($temp1['postId']);
        die('error1.2');
       }
       }
    }


    private function removeReels(){
        if(!($this->minioObject->removeData($this->contentId))){
            die('error1.3');
        }
    }

    private function removeFromDatabase(){
        if($this->contentType == 'post'){
            $sqlStmt = $this->dbObject->prepare("DELETE FROM CrownLink_Post WHERE postId = ?");
            $sqlStmt->bind_param("s",$this->contentId);
            $sqlStmt->execute();
            unset($sqlStmt);

            $sqlStmt = $this->dbObject->prepare("DELETE FROM CrownLink_Post_Comment WHERE postId = ?");
            $sqlStmt->bind_param("s",$this->contentId);
            $sqlStmt->execute();
            unset($sqlStmt);

            $sqlStmt = $this->dbObject->prepare("DELETE FROM CrownLink_Post_Like WHERE postId = ?");
            $sqlStmt->bind_param("s",$this->contentId);
            $sqlStmt->execute();
            unset($sqlStmt);

            $sqlStmt = $this->dbObject->prepare("DELETE FROM CrownLink_Save_Post WHERE postId = ?");
            $sqlStmt->bind_param("s",$this->contentId);
            $sqlStmt->execute();
            unset($sqlStmt);
        }
        else if($this->contentType == 'postCollection'){

            $sqlStmt = $this->dbObject->prepare("DELETE FROM CrownLink_Post_Collection WHERE postCollectionId = ?");
            $sqlStmt->bind_param("s",$this->contentId);
            $sqlStmt->execute();
            unset($sqlStmt);

            $sqlStmt = $this->dbObject->prepare("DELETE FROM CrownLink_Post_Collection_Comment WHERE postCollectionId = ?");
            $sqlStmt->bind_param("s",$this->contentId);
            $sqlStmt->execute();
            unset($sqlStmt);

            $sqlStmt = $this->dbObject->prepare("DELETE FROM CrownLink_Post_Collection_Like WHERE postCollectionId = ?");
            $sqlStmt->bind_param("s",$this->contentId);
            $sqlStmt->execute();
            unset($sqlStmt);

            $sqlStmt = $this->dbObject->prepare("DELETE FROM CrownLink_Save_PostCollection WHERE postCollectionId = ?");
            $sqlStmt->bind_param("s",$this->contentId);
            $sqlStmt->execute();
            unset($sqlStmt);
        }
        else{
           

            $sqlStmt = $this->dbObject->prepare("DELETE FROM CrownLink_Reels WHERE reelsId = ?");
            $sqlStmt->bind_param("s",$this->contentId);
            $sqlStmt->execute();
            unset($sqlStmt);

            $sqlStmt = $this->dbObject->prepare("DELETE FROM CrownLink_Reels_Comment WHERE reelId = ?");
            $sqlStmt->bind_param("s",$this->contentId);
            $sqlStmt->execute();
            unset($sqlStmt);

            $sqlStmt = $this->dbObject->prepare("DELETE FROM CrownLink_Reels_Like WHERE reelsId = ?");
            $sqlStmt->bind_param("s",$this->contentId);
            $sqlStmt->execute();
            unset($sqlStmt);

            $sqlStmt = $this->dbObject->prepare("DELETE FROM CrownLink_Save_Reels WHERE reelsId = ?");
            $sqlStmt->bind_param("s",$this->contentId);
            $sqlStmt->execute();
            unset($sqlStmt);
        }
        echo('success');
    }

}

$flag = $_POST['contentId'];

if(!empty($flag)){
    $bgmId = !empty($_POST['bgmId'])?$_POST['bgmId']:null;
    $classObject = new DeleteFiles($_POST['contentId'],$_POST['contentType'],$bgmId);
}