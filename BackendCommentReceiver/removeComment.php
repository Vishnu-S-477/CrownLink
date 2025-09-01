<?php
include '../database.php';
include '../API_CONTROL/API_CONTROL.php';
class RemoveComment{
    private $type = null;
    private $uniqueId = null;
    private $dbObject = "";
    public function __construct($type,$uniqueId){
        $API_OBJECT = new API_CONTROL();
        if(!($API_OBJECT->verifyUser())){
          die('Bad_Request');
        }
        $this->type = $type;
        $this->uniqueId = (int)$uniqueId;
        $this->dbObject = DatabaseConnection::connection();
        $this->removeComment();
    }
    private function removeComment(){
        if($this->type == 'post'){
            $stmt = $this->dbObject->prepare("DELETE FROM CrownLink_Post_Comment WHERE unique_id = ?");
        }
        else if($this->type == 'postCollection'){
            $stmt = $this->dbObject->prepare("DELETE FROM CrownLink_Post_Collection_Comment WHERE unique_id = ?");
        }
        else{
            $stmt = $this->dbObject->prepare("DELETE FROM CrownLink_Reels_Comment WHERE unique_id = ?");
        }
        $stmt->bind_param("i",$this->uniqueId);
        if($stmt->execute()){
            echo("Deleted Successflly");
        }
        else{
            die("Something went Wrong");
        }
    }
}

$flag = !empty($_POST['uniqueId'])?true:false;
if($flag){
 new RemoveComment($_POST['type'],$_POST['uniqueId']);
}

