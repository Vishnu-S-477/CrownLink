<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
include '../database.php';
include '../API_CONTROL/API_CONTROL.php';
class Save{
    private $dbObject = null;
    private $operation = null;
    private $saveContentType = null;
    private $contentId = null;
    private $clientUserId = null;
    private $ownerId = null;
    private $bgmId = null;

    public function __construct($operation,$saveContentType,$contentId,$clientUserId,$ownerId,$bgmId){
        $API_OBJECT = new API_CONTROL();
        if(!($API_OBJECT->verifyUser())){
          die('Bad_Request');
        }
        $this->dbObject = DatabaseConnection::connection();
        $this->operation = $operation;
        $this->saveContentType = $saveContentType;
        $this->contentId = $contentId;
        $this->clientUserId = $clientUserId;
        $this->ownerId = $ownerId;
        $this->bgmId = $bgmId;
        $this->decisionTaker();
    }

    private function decisionTaker(){
        switch($this->operation){
            case 'save':{
               $this->save();
                break;
            }
            case 'unSave':{
                $this->unSave();
                break;
            }
           
        }
    }

    private function save(){
        $time = time();
        if($this->saveContentType == 'post'){
            $stmt = $this->dbObject->prepare("INSERT INTO CrownLink_Save_Post (clientUserId,postId,postedTime,ownerId,bgmId) VALUES (?,?,?,?,?)");
            $stmt->bind_param("sssss",$this->clientUserId,$this->contentId,$time,$this->ownerId,$this->bgmId);
        }
        else if($this->saveContentType == 'postCollection'){
            $stmt = $this->dbObject->prepare("INSERT INTO CrownLink_Save_PostCollection (clientUserId,postCollectionId,postedTime,ownerId,bgmId) VALUES (?,?,?,?,?)");
            $stmt->bind_param("sssss",$this->clientUserId,$this->contentId,$time,$this->ownerId,$this->bgmId);
        }
        else if($this->saveContentType == 'reel'){
            $stmt = $this->dbObject->prepare("INSERT INTO CrownLink_Save_Reels (clientUserId,reelsId,postedTime,ownerId) VALUES (?,?,?,?)");
            $stmt->bind_param("ssss",$this->clientUserId,$this->contentId,$time,$this->ownerId);
        }
      
       if($stmt->execute()){
        echo('Saved Successfully');
       }
       $stmt->close();
    }

    private function unSave(){
        if($this->saveContentType == 'post'){
            $stmt = $this->dbObject->prepare("DELETE FROM CrownLink_Save_Post WHERE clientUserId = ? AND postId = ?");
            $stmt->bind_param("ss",$this->clientUserId,$this->contentId);
        }
        else if($this->saveContentType == 'postCollection'){
            $stmt = $this->dbObject->prepare("DELETE FROM CrownLink_Save_PostCollection WHERE clientUserId = ? AND postCollectionId = ?");
            $stmt->bind_param("ss",$this->clientUserId,$this->contentId);
        }
        else if($this->saveContentType == 'reel'){
            $stmt = $this->dbObject->prepare("DELETE FROM CrownLink_Save_Reels WHERE clientUserId = ? AND reelsId = ?");
            $stmt->bind_param("ss",$this->clientUserId,$this->contentId);
        }
      
       if( $stmt->execute()){
        echo('Removed Successfully');
       }
       $stmt->close();
    }


    
}

$flag = !empty($_POST['contentId'])?true:false;

if($flag){
    $classObject = new Save($_POST['operation'],$_POST['saveContentType'],$_POST['contentId'],$_POST['clientUserId'],$_POST['ownerId'],$_POST['bgmId']);
}

