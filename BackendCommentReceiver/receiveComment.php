<?php


include '../BackendCommentGenerator/contentGenerate.php';
class commentReceiver{
    private $dbObject = null;
    private $userId = null;
    private $message = null;
    private $identifierId = null;
    private $commentType = null;

    public function __construct($userId,$message,$commentType,$identifierId){
      $API_OBJECT = new API_CONTROL();
      if(!($API_OBJECT->verifyUser())){
        die('Bad_Request');
      }
        $this->dbObject = DatabaseConnection::connection();
        $this->userId = $userId;
        $this->message = $message;
        $this->commentType = $commentType;
        $this->identifierId = $identifierId;
        $this->addToDatabase();
    }


    private function addToDatabase(){
        $time = time();
       if($this->commentType == 'post'){
        $stmt = $this->dbObject->prepare("INSERT INTO CrownLink_Post_Comment (user_id,postTime,message,postId) VALUES(?,?,?,?)");
        
       }
       else if($this->commentType == 'postCollection'){
        $stmt = $this->dbObject->prepare("INSERT INTO CrownLink_Post_Collection_Comment (user_id,postTime,message,postCollectionId) VALUES(?,?,?,?)");
        
       }
       else{
        $stmt = $this->dbObject->prepare("INSERT INTO CrownLink_Reels_Comment (user_id,postTime,message,reelId) VALUES(?,?,?,?)");
       }

       $stmt->bind_param("ssss",$this->userId,$time,$this->message,$this->identifierId);
       if($stmt->execute()){
        $this->generateContent();
       }
       else{
        echo('error in comment storing');
       }
    }

    private function generateContent(){
      $generateObject =   new GenerateComment($this->userId,$this->commentType,$this->identifierId,'content');

    }
}


$flag = !empty($_POST['message'])?true:false;

if($flag){
   new commentReceiver($_POST['userId'],$_POST['message'],$_POST['commentType'],$_POST['commentId']);
}

