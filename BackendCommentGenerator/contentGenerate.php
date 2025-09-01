<?php
  include '../database.php';
  include '../UrlDeliveryDriver.php';
  include '../API_CONTROL/API_CONTROL.php';
class GenerateComment{
   private $userId = null;
   private $contentId = null;
   private $contentType = null;
   private $dbObject = null;
   private $minioObject = null;
   private $singleRequest = null;
   private $limit = null;
   private $totalMessage = 0;
   private $deliveryContent = '';
   private $num = 0;

   public function __construct($userId,$contentType,$contentId,$singleRequest){
    $API_OBJECT = new API_CONTROL();
        if(!($API_OBJECT->verifyUser())){
          die('Bad_Request');
        }
    $this->userId = $userId;
    $this->contentType = $contentType;
    $this->contentId = $contentId;
    $this->singleRequest = $singleRequest;
    $this->dbObject = DatabaseConnection::connection();
    $this->minioObject = new UrlDelivery();
    $this->limit = 1;
    $this->generateComment();
   }

  


   private function generateComment(){
    $sqlData = [];
    $profileUrl = [];

   if($this->contentType == 'post'){
    if($this->singleRequest == null){
        $stmt = $this->dbObject->prepare("SELECT user_id,message,unique_id FROM CrownLink_Post_Comment WHERE postId = ? ORDER BY postTime DESC");
        $stmt->bind_param("s",$this->contentId);
    }
    else{
        $stmt = $this->dbObject->prepare("SELECT user_id,message,unique_id FROM CrownLink_Post_Comment WHERE postId = ? AND user_id = ? ORDER BY postTime DESC LIMIT ?");
        $stmt->bind_param("ssi",$this->contentId,$this->userId,$this->limit);
    }
   }
   else if($this->contentType == 'postCollection'){
    if($this->singleRequest == null){
        $stmt = $this->dbObject->prepare("SELECT user_id,message,unique_id FROM CrownLink_Post_Collection_Comment WHERE postCollectionId = ? ORDER BY postTime DESC");
        $stmt->bind_param("s",$this->contentId);
    }
    else{
        $stmt = $this->dbObject->prepare("SELECT user_id,message,unique_id FROM CrownLink_Post_Collection_Comment WHERE postCollectionId = ? AND user_id = ? ORDER BY postTime DESC LIMIT ?");
        $stmt->bind_param("ssi",$this->contentId,$this->userId,$this->limit);
    }
   }
   else{
    if($this->singleRequest == null){
        $stmt = $this->dbObject->prepare("SELECT user_id,message,unique_id FROM CrownLink_Reels_Comment WHERE reelId = ? ORDER BY postTime DESC");
        $stmt->bind_param("s",$this->contentId);
    }
    else{
        $stmt = $this->dbObject->prepare("SELECT user_id,message,unique_id FROM CrownLink_Reels_Comment WHERE reelId = ? AND user_id = ? ORDER BY postTime DESC LIMIT ?");
        $stmt->bind_param("ssi",$this->contentId,$this->userId,$this->limit);
    }
   }
    
    $stmt->execute();
    $tem = $stmt->get_result();
    while($temp = $tem->fetch_assoc()){
     $sqlData[] = $temp;
    }
   
    foreach($sqlData as $temp){
     $stmt = $this->dbObject->prepare("SELECT profileData FROM Authorization WHERE userId = ?");
     $stmt->bind_param("s",$temp['user_id']);
     $stmt->execute();
     $tem  = $stmt->get_result();
     while($temp = $tem->fetch_assoc()){
        $profileUrl[] = $this->minioObject->getUrl($temp['profileData']);
     }
    }

    foreach($sqlData as $temp){
       $message =  $temp['message'];
        $profileURL  =  $profileUrl[$this->num++];
        $uniqueId = $temp['unique_id'];

        $deleteBox = ($this->userId == $temp['user_id'])?"<div class='commentdeleteContainer'>
        <img src='LOGOS/deleteIcon.png' class='commentdeleteIconStyle' data-unique-id='$uniqueId' data-content-type='$this->contentType'>
    </div>":'';

        $css = ($this->userId == $temp['user_id'])?"":"width:87%";

        $this->deliveryContent .= "
        <div class='commentuserContainer'>
    <div class='commentprofileContainer'>
        <img src='$profileURL' class='commentprofileImageStyle'>
    </div>
    <div class='commentmessageNameContainer' style='$css'>
        <div class='commentuserNameContainer'>Vishnu S</div>
        <div class='commentuserMessageContainer'>
           $message
        </div>
    </div>
    $deleteBox
</div>
        ";
        $this->totalMessage++;
    }
   }

   public function __destruct(){
    echo(json_encode([
        'deliveryContent'=>$this->deliveryContent,
        'totalMessage'=>$this->totalMessage
    ]));
   }

  

   



}

$flag1 = !empty($_POST['message'])?false:true;
$flag2 = !empty($_POST['userId'])?true:false;
$singleRequest = !empty($_POST['singleRequest'])?$_POST['singleRequest']:null;

if($flag1 && $flag2){
    new GenerateComment($_POST['userId'],$_POST['commentType'],$_POST['commentId'],$singleRequest);
}


//new GenerateComment('vish@2005','post','vish200520240716214219jpg.jpeg',null);