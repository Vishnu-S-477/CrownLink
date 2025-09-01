<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
include 'database.php';
include 'API_CONTROL/API_CONTROL.php';
class LikeAction{
    private $dbObject = null;
    private $actionId = null;
    private $clientUserId = null;
    private $action = null;
    private $type = null;

    public function __construct($actionId,$clientUserId,$action,$type,$dbObject){

        $API_OBJECT = new API_CONTROL();
        if(!($API_OBJECT->verifyUser())){
          die('Bad_Request');
        }
       
        $this->clientUserId = $clientUserId;
        $this->actionId = $actionId;
        $this->action = $action;
        $this->type = $type;
        $this->dbObject = $dbObject;
        $this->decisionMaker();
    }

    private function  decisionMaker(){
        if($this->type == 'reel'){
            $this->reelsTable();
        }
        else if($this->type == 'post'){
           $this->postTable();
        }
        else{
            $this->postCollectionTable();
        }
    }



    private function reelsTable(){
        $reelId = $this->actionId;
        $clientUserId = $this->clientUserId;
        if($this->action == 'add'){
            $stmt = $this->dbObject->prepare("INSERT INTO CrownLink_Reels_Like VALUES(?,?)");
            $stmt->bind_param("ss",$reelId,$clientUserId);
           if($stmt->execute()){
            echo("added");
           }
           else{
            echo('someThing went Wrong');
           }
        }
        else{
            $stmt = $this->dbObject->prepare("DELETE FROM CrownLink_Reels_Like WHERE reelsId = ? AND likedUserId = ?");
            $stmt->bind_param("ss",$reelId,$clientUserId);
           if($stmt->execute()){
            echo("removed");
           }
           else{
            echo('someThing went Wrong');
           }
        }
    }

    private function  postTable(){
        $postId = $this->actionId;
        $clientUserId = $this->clientUserId;
        if($this->action == 'add'){
            $stmt = $this->dbObject->prepare("INSERT INTO CrownLink_Post_Like VALUES(?,?)");
            $stmt->bind_param("ss",$postId,$clientUserId);
           if($stmt->execute()){
            echo("added");
           }
           else{
            echo('someThing went Wrong');
           }
        }
        else{
            $stmt = $this->dbObject->prepare("DELETE FROM CrownLink_Post_Like WHERE postId = ? AND likedUserId = ?");
            $stmt->bind_param("ss",$postId,$clientUserId);
           if($stmt->execute()){
            echo("removed");
           }
           else{
            echo('someThing went Wrong');
           }
        }
    }

    private function postCollectionTable(){
       
            $postCollectionId = $this->actionId;
            $clientUserId = $this->clientUserId;
            if($this->action == 'add'){
                $stmt = $this->dbObject->prepare("INSERT INTO CrownLink_Post_Collection_Like VALUES(?,?)");
                $stmt->bind_param("ss",$postCollectionId,$clientUserId);
               if($stmt->execute()){
                echo("added");
               }
               else{
                echo('someThing went Wrong');
               }
            }
            else{
                $stmt = $this->dbObject->prepare("DELETE FROM CrownLink_Post_Collection_Like WHERE postCollectionId = ? AND likedUserId = ?");
                $stmt->bind_param("ss",$postCollectionId,$clientUserId);
               if($stmt->execute()){
                echo("removed");
               }
               else{
                echo('someThing went Wrong');
               }
            }
        }
    }


$actionId = $_POST['actionId'];
$clientUserId = $_POST['clientUserId'];
$action = $_POST['action'];
$type = $_POST['type'];
$dbObject = DatabaseConnection::connection();

$classObject = new LikeAction($actionId,$clientUserId,$action,$type,$dbObject);

//$classObject = new LikeAction('vish2005videoplayback.mp4','vish@2005','add','reel',$dbObject);