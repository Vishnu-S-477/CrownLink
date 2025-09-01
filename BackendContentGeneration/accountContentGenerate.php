<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include '../database.php';
include '../UrlDeliveryDriver.php';

class accountContentGenerate{
    private $initialTemplateCount = 0;
    private $initialPostCount = 0;
    private $initialPostCollectionCount = 0;
    private $initialReelsCount = 0;
    private $loadedTemplate = 0;
    private $operation = null;
    private $userId = null;
    private $contentType = null;
    private $dbObject = null;
    private $urlClassObject = null;
    private $deliveryContent = null;
    private $specificPostPostCollectCount = 0;
    private $loadedPostTemplate = 0;
    private $loadedPostCollectionTemplate = 0;


    public function __construct($operation,$initialTemplateCount,$initialPostCount,$initialPostCollectionCount,$initialReelsCount,$contentType,$userId){
        $this->operation = $operation;
        $this->initialPostCount = $initialPostCount;
        $this->initialPostCollectionCount = $initialPostCollectionCount;
        $this->initialReelsCount = $initialReelsCount;
        $this->initialTemplateCount = $initialTemplateCount;
        $this->contentType = $contentType;
        $this->userId = $userId;
        $this->specificPostPostCollectCount = $initialTemplateCount;
        /*
        echo("operation type : $this->operation");
        echo("<br>");
        echo("contentType : $this->contentType");
        echo("<br>");
        echo("initial Post Count : $this->initialPostCount");
        echo("<br>");
        echo("initial Post Collection Count : $this->initialPostCollectionCount");
        echo("<br>");
        echo("initial Reels Count : $this->initialReelsCount");
       die();
       */
       $this->dbObject = DatabaseConnection::connection();
       $this->urlClassObject = new UrlDelivery();
        $this->decisionFunction();
    }

    private function  decisionFunction(){
        if($this->contentType == 'post'){
            $this->getPostTemplate();
           $this->getPostCollectionTemplate();
        }
        else if($this->contentType == 'reels'){
            $this->getReelsTemplate();
        }
    }


    private function getPostTemplate(){
       $result = [];

        $offset = $this->initialPostCount-1;
        $limit =3;
        $userId = $this->userId;
        if($this->operation == 'myPost'){
            $stmt = $this->dbObject->prepare("SELECT postId,bgmId FROM CrownLink_Post WHERE userId = ?  ORDER BY postTime DESC LIMIT ? OFFSET ?");
            $stmt->bind_param("sss",$userId,$limit,$offset);
        }
        else{
            $stmt = $this->dbObject->prepare("SELECT postId FROM CrownLink_Save_Post WHERE clientUserId = ?  ORDER BY postedTime DESC LIMIT ? OFFSET ?");
            $stmt->bind_param("sss",$userId,$limit,$offset);
        }
        $stmt->execute();
        $temp = $stmt->get_result();
        while($teemps = $temp->fetch_assoc()){
            $postId = !empty($teemps['postId'])?$teemps['postId']:null;
            $bgmId = !empty($teemps['bgmId'])?$teemps['bgmId']:null;
            $url = !empty($postId)?$this->urlClassObject->getUrl($postId):'#';
           
            $result[] = ['postId'=>$postId,'url'=>$url,'bgmId'=>$bgmId];
        }

        foreach($result as $variab){
            $threeDot = '';
           $removeData = '';
            if($this->operation != 'saved'){
               $threeDot = "<img src='LOGOS/whiteThreeDot.png' class='accountMenuIconStyle'>";
                $postId = $variab['postId'];
                $bgmData = '';
                $bgmId = $variab['bgmId'];
                if($variab['bgmId'] != null){
                    $bgmData = "<div class='addRemoveBgmOption' data-content-type='post' data-content-id='$postId'  data-bgm-status='yes' data-bgm-id='$bgmId'>Remove BGM</div>";
                }
                else{
                    $bgmData = "<div class='addRemoveBgmOption' data-content-type='post' data-content-id='$postId'  data-bgm-status='no' data-bgm-id='$bgmId'>Add BGM</div>";
                }
                $removeData = "<div class='optionToRemoveParent'>
      <div class='accountRemoveItemOptionDriver'>
      <div class='removeItemsCloseButton'>X</div>
      </div>
      <div class='removeItemOption' data-content-type='post'  data-content-id='$postId'>Remove Post</div>
     $bgmData
  </div>";
            }

            
            $url = $variab['url'];
            
           
           
            $variable = "<div class='childBox posts-$this->specificPostPostCollectCount post-$this->initialPostCount main-$this->initialTemplateCount'>
 $threeDot
  $removeData
   <img src='$url' class='imageVideoStyle' data-count='$this->initialPostCount' data-content-type='post' data-native-content='post' data-content-id='$postId' data-operation='$this->operation'>
</div>";

$this->deliveryContent .= $variable;

$this->initialPostCount++;
$this->initialTemplateCount++;
$this->loadedTemplate++;
$this->specificPostPostCollectCount++;
$this->loadedPostTemplate++;
        }

    }

    private function getPostCollectionTemplate(){
         $postCollectionIds = [];
        $result = [];
 
         $offset = $this->initialPostCollectionCount-1;
         $limit = 3;
         $userId = $this->userId;
        if($this->operation == 'myPost'){
            $stmt = $this->dbObject->prepare("SELECT MIN(postId) AS postId,postCollectionId,MIN(bgmId) AS bgmId FROM CrownLink_Post_Collection WHERE userId = ? GROUP BY postCollectionId  ORDER BY max(postTime) DESC LIMIT ? OFFSET ?");
            $stmt->bind_param("sss",$userId,$limit,$offset);
            $stmt->execute();
            $temp = $stmt->get_result();
         while($teemps = $temp->fetch_assoc()){
             $postId = $teemps['postId'];
             $postCollectionId = $teemps['postCollectionId'];
             $bgmId = !empty($teemps['bgmId'])?$teemps['bgmId']:null;
             $url = $this->urlClassObject->getUrl($postId);
             $result[] = ['postId'=>$postId,'url'=>$url,'bgmId'=>$bgmId,'postCollectionId'=>$postCollectionId];
         }
        }
        else{
            $stmt1 = $this->dbObject->prepare("SELECT postCollectionId FROM CrownLink_Save_PostCollection WHERE clientUserId = ? ORDER BY postedTime DESC  LIMIT ? OFFSET ?");
            $stmt1->bind_param("sss",$userId,$limit,$offset);
            $stmt1->execute();
            $temp = $stmt1->get_result();
            while($g = $temp->fetch_assoc()){
               $postCollectionIds[] =  $g['postCollectionId'];
            }
            $stmt1->close();
           for($i=0;$i<count($postCollectionIds);$i++){
            $stmt = $this->dbObject->prepare("SELECT MIN(postId) AS postIds FROM CrownLink_Post_Collection WHERE postCollectionId = ?");
            $stmt->bind_param("s",$postCollectionIds[$i]);
            $stmt->execute();
            $temp = $stmt->get_result();
            $tempResult = $temp->fetch_assoc();
            $url = $this->urlClassObject->getUrl($tempResult['postIds']);
            $result[] = ['url'=>$url,'postCollectionId'=>$postCollectionIds[$i]];
           }
            
        }
         

         foreach($result as $variab){
           $remove = "";
           $threeDot = "";
           if($this->operation != 'saved'){
                $postCollectionId = $variab['postCollectionId'];
                $bgmId = $variab['bgmId'];
                $threeDot = "<img src='LOGOS/whiteThreeDot.png' class='accountMenuIconStyle'>";
                    if($variab['bgmId'] != null){
                        $bgmData = "<div class='addRemoveBgmOption' data-content-type='postCollection' data-content-id='$postCollectionId'  data-bgm-status='yes' data-bgm-id='$bgmId'>Remove BGM</div>";
                    }
                    else{
                        $bgmData = "<div class='addRemoveBgmOption' data-content-type='postCollection' data-content-id='$postCollectionId'  data-bgm-status='no' data-bgm-id='$bgmId'>Add BGM</div>";
                    }

                    $remove = " <div class='optionToRemoveParent'>
                        <div class='accountRemoveItemOptionDriver'>
                        <div class='removeItemsCloseButton'>X</div>
                        </div>
                        <div class='removeItemOption' data-content-type='postCollection' data-content-id='$postCollectionId'>Remove Post</div>
                        $bgmData
                    </div>";

           }

          $postCollectId = $variab['postCollectionId'];
            $url = $variab['url'];
            
            $postCollectionCount = $this->initialPostCollectionCount;
           
                        $variable = "<div class='childBox posts-$this->specificPostPostCollectCount postCollection-$postCollectionCount main-$this->initialTemplateCount'>
           $threeDot
           $remove
            <img src='$url' class='imageVideoStyle' data-count='$postCollectionCount'  data-content-type='post' data-native-content='postCollection' data-content-id='$postCollectId' data-operation='$this->operation'>
            </div>";

            $this->deliveryContent .= $variable;
            $this->initialTemplateCount++;
            $this->initialPostCollectionCount++;
            $this->loadedTemplate++;
            $this->specificPostPostCollectCount++;
            $this->loadedPostCollectionTemplate++;
        }
      
 
 
     }



     private function getReelsTemplate(){

        $result = [];
        $threeDot = "";
         $offset = $this->initialReelsCount-1;
         $limit = 3;
         $userId = $this->userId;
         if($this->operation != 'saved'){
            $threeDot = "<img src='LOGOS/whiteThreeDot.png' class='accountMenuIconStyle'>";
            $stmt = $this->dbObject->prepare("SELECT reelsId FROM CrownLink_Reels WHERE userId = ?  ORDER BY postedTime DESC LIMIT ? OFFSET ?");
            $stmt->bind_param("sss",$userId,$limit,$offset);
         }
         else{
            $stmt = $this->dbObject->prepare("SELECT reelsId FROM CrownLink_Save_Reels WHERE clientUserId = ?  ORDER BY postedTime DESC LIMIT ? OFFSET ?");
            $stmt->bind_param("sss",$userId,$limit,$offset);
         }
         $stmt->execute();
         $temp = $stmt->get_result();
         while($teemps = $temp->fetch_assoc()){
             $postId = !empty($teemps['reelsId'])?$teemps['reelsId']:null;
             $url = !empty($postId)?$this->urlClassObject->getUrl($postId):'#';
            
             $result[] = ['reelsId'=>$postId,'url'=>$url];
         }
 
         foreach($result as $variab){
            
            $remove = "";
             $reelsId = $variab['reelsId'];
             $url = $variab['url'];
             if($this->operation != 'saved'){
              $remove = "<div class='optionToRemoveParent'>
       <div class='accountRemoveItemOptionDriver'>
       <div class='removeItemsCloseButton'>X</div>
       </div>
       <div class='removeItemOption' data-content-type='reel' data-content-id='$reelsId'>Remove Reel</div>
   </div>";
             }
            
            
             $variable = "<div class='childBox reels-$this->initialReelsCount main-$this->initialReelsCount'>
            $threeDot
            $remove
                <video  muted class='imageVideoStyle' data-count='$this->initialReelsCount' data-content-type='reels' data-native-content='reels' data-content-id='$reelsId' data-operation='$this->operation'>
                <source src='$url' >
                </video>
            </div>";
            
            $this->deliveryContent .= $variable;
            
            $this->initialReelsCount++;
            $this->loadedTemplate++;
         }

 
     }


     public function __destruct(){
        if($this->contentType == 'post'){
            $result = json_encode(['deliveryContent'=>$this->deliveryContent,'totalDeliveredBox'=>$this->loadedTemplate,'totalPostCount'=>$this->loadedPostTemplate,'totalPostCollectionCount'=>$this->loadedPostCollectionTemplate]);
            echo($result);
          }
          else{
            $result = json_encode(['deliveryContent'=>$this->deliveryContent,'totalDeliveredBox'=>$this->loadedTemplate]);
            echo($result);
          }
     }

    

}



$flag = !empty($_POST['userId'])?$_POST['userId']:null;


if($flag != null){
$classObject = new accountContentGenerate($_POST['operation'],$_POST['initialCount'],$_POST['postCount'],$_POST['postCollectionCount'],$_POST['reelsCount'],$_POST['contentType'],$_POST['userId']);
}

//$classObject = new accountContentGenerate('myPost',1,1,1,1,'post','vish@2005');
