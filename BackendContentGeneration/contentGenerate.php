<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
/* 
include '../database.php';
include '../UrlDeliveryDriver.php';
*/ 
$condition = !empty($_POST['initialTotalCount'])?true:null;
if($condition != null){
  include '../database.php';
  include '../UrlDeliveryDriver.php';

}
class ContentGenerate{
   
    public $initialTemplateCount = 0;

    public $limitTemplate = 0;

    public $loadedTemplate = 0;

    public $loadedPost = 0;

    public $loadedPostCollection = 0;

    public $loadedReels = 0;

    public $initialReelsCount = 0;

    public $limitReelsTemplate = 0;

    public $initialPostCount = 0;

    public $limitPostTemplate = 0;

    public $initialPostCollectionCount = 0;

    public $limitPostCollectionTemplate = 0;

    public $homemInitialCount = 0;

    public $postmInitialCount = 0;

    public $reelmInitialCount = 0;

    public $deliveryContent = "";

    private $operation = null;

    private $dbObject = null;

    private $urlDeliveryObject = null;

   private $clientUserId = null;

   public $pageType = null;

    public function __construct($initialTemplateCount,$limitTemplate,$homemInitialCount,$postmInitialCount,$reelmInitialCount,$initialPostCount,$initialPostCollectionCount,$initialReelsCount,$clientUserId,$pageType,$operation,$urlDeliveryObject){
        $this->initialTemplateCount = $initialTemplateCount;
        $this->limitTemplate = $limitTemplate;
        $this->initialReelsCount = $initialReelsCount;
        $this->initialPostCount = $initialPostCount;
        $this->initialPostCollectionCount = $initialPostCollectionCount;
        $this->dbObject =  DatabaseConnection::connection();
        $this->urlDeliveryObject = $urlDeliveryObject;
        $this->clientUserId = $clientUserId;
        $this->pageType = $pageType;
        $this->operation = $operation;
        $this->homemInitialCount = $homemInitialCount;
        $this->postmInitialCount = $postmInitialCount;
        $this->reelmInitialCount = $reelmInitialCount;
        $this->splitContent();
    }

    public function splitContent(){
      
      if($this->pageType == 'home'){
        $this->limitPostTemplate  = 1;
        $this->limitPostCollectionTemplate = 1;
      }
      else if($this->pageType == 'post'){
        $this->limitPostTemplate  = 3;
        $this->limitPostCollectionTemplate = 3;
      }
      else if($this->pageType == 'reels'){
        $this->limitPostTemplate  = 0;
        $this->limitPostCollectionTemplate = 0;
      }
    }

    public  function generateReels(){
      $sqlStmt = null;
      if(!($this->pageType == 'post')){

        $sqlRetrievedArray = [];
      $sqlInitialReelTemplate = $this->initialReelsCount-1;
      $this->limitReelsTemplate = ($this->limitTemplate - $this->loadedTemplate >0)?$this->limitTemplate - $this->loadedTemplate:0;
    
        if($this->operation == 'myPost'){
          $sqlStmt = $this->dbObject->prepare("SELECT reelsId,userId FROM CrownLink_Reels WHERE  userId = ? ORDER BY postedTime DESC LIMIT  ? OFFSET ? ");
          $sqlStmt->bind_param("sss",$this->clientUserId,$this->limitTemplate,$sqlInitialReelTemplate);
        }
        else if($this->operation == 'saved'){
           $sqlStmt = $this->dbObject->prepare("SELECT reelsId,ownerId AS userId FROM CrownLink_Save_Reels WHERE clientUserId = ? ORDER BY postedTime DESC LIMIT ? OFFSET ?");
           $sqlStmt->bind_param("sss",$this->clientUserId,$this->limitTemplate,$sqlInitialReelTemplate);
        }
        else{
         $sqlStmt = $this->dbObject->prepare("SELECT reelsId,userId FROM CrownLink_Reels ORDER BY postedTime DESC LIMIT  ? OFFSET ? ");
         $sqlStmt->bind_param("ss",$this->limitReelsTemplate,$sqlInitialReelTemplate);
        }
     
     
      
      $sqlStmt->execute();
      $tempResult = $sqlStmt->get_result();
      while($result = $tempResult->fetch_assoc()){
        $sqlRetrievedArray[] = $result;
      }
     
      
      $tempResult->free_result();
      $sqlStmt->close();

      // code to find the Save
      $saveArray = [];
      for($i=0;$i<count($sqlRetrievedArray);$i++){
        $reelId = $sqlRetrievedArray[$i]['reelsId'];
        $reelOwnerId = $sqlRetrievedArray[$i]['userId'];
        $stmt = $this->dbObject->prepare("SELECT clientUserId  FROM CrownLink_Save_Reels WHERE reelsId = ? AND clientUserId = ?");
      $stmt->bind_param("ss",$reelId,$this->clientUserId);
      $stmt->execute();
      $tempResult = $stmt->get_result();
      $res = $tempResult->fetch_assoc();
      $saveArray[] = !empty($res['clientUserId'])?"<img class='saveButtonStyle' data-condition='1' data-item-id='$reelId' data-owner-id=' $reelOwnerId' data-item-type='reel' src='LOGOS/homeSave.png'>":" <img class='saveButtonStyle' data-condition='0' data-item-id='$reelId' data-owner-id=' $reelOwnerId' data-item-type='reel' src='LOGOS/homeNotSave.png'>";
      }
     
      // code to find the Save


      //code to get Client Like To Post or Not 

      $userLikeArray = [];
      $totalLikeArray = [];
     
      for($i=0;$i<count($sqlRetrievedArray);$i++){
        $instanceReelId = $sqlRetrievedArray[$i]['reelsId'];
        $clientUserId = $this->clientUserId;
        $likeSqlStmt = $this->dbObject->prepare("SELECT COUNT(CASE WHEN likedUserId = ? THEN 1 END) AS userLikeCount, COUNT(*) AS totalLikeCount FROM CrownLink_Reels_Like WHERE reelsId = ?");
        $likeSqlStmt->bind_param("ss",$clientUserId,$instanceReelId);
        $likeSqlStmt->execute();
        $partialResult = $likeSqlStmt->get_result();
        $temp = $partialResult->fetch_assoc();
        $userLikeArray[] = !empty($temp['userLikeCount'])?$temp['userLikeCount']:0;
        $totalLikeArray[] = !empty($temp['totalLikeCount'])?$temp['totalLikeCount']:0;
      }
      
      //print_r($userLikeArray);

      $userNameArray = [];
       $userProfileMetaData = [];

       
      
 
       for($i = 0; $i<count($sqlRetrievedArray); $i++){
        $userId = trim($sqlRetrievedArray[$i]['userId']);
         $sqlStmt1 = $this->dbObject->prepare("SELECT userName,profileData FROM Authorization WHERE userId = ?");
         $sqlStmt1->bind_param("s",$userId);
         $sqlStmt1->execute();
         $tempResult = $sqlStmt1->get_result();
         while($result = $tempResult->fetch_assoc()){
           $userNameArray[] = $result['userName'];
          $userProfileMetaData[] = $result['profileData'];
         }
        
       }
     
      
 
       

             $userProfileData  = [];
      $userReelsData = [];

      for($i=0; $i<count($sqlRetrievedArray);$i++){
        
        $userReelsData[] =  $this->urlDeliveryObject->getUrl($sqlRetrievedArray[$i]['reelsId']);
        $userProfileData[] = !empty($userProfileMetaData[$i])?$this->urlDeliveryObject->getUrl($userProfileMetaData[$i]):'#';
      }
    
     // print_r($userProfileData);
        $pageType = $this->pageType;
        for($i =0; $i<count($sqlRetrievedArray); $i++){

          $profile = $userProfileData[$i];

          $userName = $userNameArray[$i];

          $reelsURL = $userReelsData[$i];   
        
           
          $likeCondition = !empty($userLikeArray[$i])?$userLikeArray[$i]:0;
          $likeSrcButton = !empty($likeCondition)?'LOGOS/homeLike.png':'LOGOS/homeNotLike.png';
          $reelId = $sqlRetrievedArray[$i]['reelsId'];
          $totalLikeCount = $totalLikeArray[$i];
   
          $saveButton = $saveArray[$i];

            $temp = "  <div class='appendingParentContainer $pageType main-count-$this->initialTemplateCount homem-$this->homemInitialCount postm-$this->postmInitialCount  reelm-$this->reelmInitialCount reels-$this->initialReelsCount' style='display:flex;width:100%;height:100%;'>
        
        <div class='leftMainContainer'></div>
    
    
    <div class='centerMainContainer'>
        <div class='mainHeaderContainer'>
            <img src='$profile' class='profilePhotoStyle'>
            <div class='profileNameStyle'>$userName</div>
        </div>
        <div class='mainBodyContainer'>
            <video class='videoStyle'  muted loop>
            <source src='$reelsURL'>
        </video>
        <button class='muteButtonStyle'>
              <img src='LOGOS/mutedAudio.png' class='muteImageStyle'>
          </button>           
        </div>
        <div class='mainFooterContainer'>
               <div class='likeCommentContainer'>
                <div class='likeButtonContainer'>
                    <img class='likeButtonStyle' src='$likeSrcButton' data-action-id='$reelId' data-like-condition='$likeCondition' data-type='reel' >
                    <div class='likeCountStyle'>$totalLikeCount</div>
                  </div>
                  <div class='commentButtonContainer'>
                    <img class='commentButtonStyle' src='LOGOS/homeComment.png' data-comment-id='$reelId' data-comment-type='reel'>
                  </div>
               </div>
                
                <div class='saveButtonContainer'>
                  $saveButton
                </div>
        </div>
    </div>

    <div class='rightMainContainer'></div>
    </div>

  ";
  $this->deliveryContent .= $temp;
  $this->loadedTemplate++;
  $this->initialTemplateCount++;
  $this->loadedReels++;
  $this->initialReelsCount++;
  $this->homemInitialCount++;
  $this->postmInitialCount++;
  $this->reelmInitialCount++;
        }
      }

    }



    public function generatePost(){
     
      if($this->pageType != 'reels'){
       
        $sqlInitialPostTemplate = $this->initialPostCount-1;
      $sqlRetrievedArray = [];
     
    
      if($this->operation == 'myPost'){
        $sqlStmt = $this->dbObject->prepare("SELECT postId,userId,bgmId FROM CrownLink_Post WHERE userId = ? ORDER BY postTime DESC LIMIT  ? OFFSET ? ");
      $sqlStmt->bind_param("sss",$this->clientUserId,$this->limitTemplate,$sqlInitialPostTemplate);
      }
      else if($this->operation == 'saved'){
        $sqlStmt = $this->dbObject->prepare("SELECT postId,ownerId AS userId,bgmId FROM CrownLink_Save_Post WHERE clientUserId = ? ORDER BY postedTime DESC LIMIT  ? OFFSET ? ");
        $sqlStmt->bind_param("sss",$this->clientUserId,$this->limitTemplate,$sqlInitialPostTemplate);
      }
      else{
        $sqlStmt = $this->dbObject->prepare("SELECT postId,userId,bgmId FROM CrownLink_Post  ORDER BY postTime DESC LIMIT  ? OFFSET ? ");
      $sqlStmt->bind_param("ss",$this->limitPostTemplate,$sqlInitialPostTemplate);
      }
    
      $sqlStmt->execute();
      $tempResult = $sqlStmt->get_result();
      while($result = $tempResult->fetch_assoc()){
        $sqlRetrievedArray[] = $result;
      }
      $tempResult->free_result();
      $sqlStmt->close();

      $userNameArray = [];
     $userProfileMetaData = [];

      // code to find the Save
      $saveArray = [];
      for($i=0;$i<count($sqlRetrievedArray);$i++){
        $postId = $sqlRetrievedArray[$i]['postId'];
        $postOwnerId = $sqlRetrievedArray[$i]['userId'];
        $bgmId = $sqlRetrievedArray[$i]['bgmId'];
        $stmt = $this->dbObject->prepare("SELECT clientUserId  FROM CrownLink_Save_Post WHERE postId = ? AND clientUserId = ?");
      $stmt->bind_param("ss",$postId,$this->clientUserId);
      $stmt->execute();
      $tempResult = $stmt->get_result();
      $res = $tempResult->fetch_assoc();
      $saveArray[] = !empty($res['clientUserId'])?"<img class='saveButtonStyle' data-condition='1' data-item-id='$postId' data-bgm-id=' $bgmId' data-owner-id='$postOwnerId' data-item-type='post' src='LOGOS/homeSave.png'>":" <img class='saveButtonStyle' data-condition='0' data-item-id='$postId' data-bgm-id=' $bgmId' data-owner-id='$postOwnerId' data-item-type='post' src='LOGOS/homeNotSave.png'>";
      }
     
      // code to find the Save
     

      for($i = 0; $i<count($sqlRetrievedArray); $i++){
        $sqlStmt1 = $this->dbObject->prepare("SELECT userName,profileData FROM Authorization WHERE userId = ?");
        $sqlStmt1->bind_param("s",$sqlRetrievedArray[$i]['userId']);
        $sqlStmt1->execute();
        $tempResult = $sqlStmt1->get_result();
        while($result = $tempResult->fetch_assoc()){
          $userNameArray[] = $result['userName'];
         $userProfileMetaData[] = $result['profileData'];
        }
       
      }

      $postLikeArray = [];

      $totalPostLikeArray = [];

      // code for generate the like in post
      $clientUserId = $this->clientUserId;
      for($i=0;$i<count($sqlRetrievedArray);$i++){
        $postId = $sqlRetrievedArray[$i]['postId'];
        $sqlStmt2 = $this->dbObject->prepare("SELECT COUNT(CASE WHEN likedUserId = ? THEN 1 END) AS clientLike , COUNT(*) AS totalLike  FROM CrownLink_Post_Like WHERE postId = ?");
        $sqlStmt2->bind_param("ss",$clientUserId,$postId);
        $sqlStmt2->execute();
       $temp =  $sqlStmt2->get_result();
       $tempResult = $temp->fetch_assoc();
       $postLikeArray[] = !empty($tempResult['clientLike'])?$tempResult['clientLike']:0;
       $totalPostLikeArray[] = !empty($tempResult['totalLike'])?$tempResult['totalLike']:0;
      }



//print("yes working");
    
//print(!empty($sqlRetrievedArray[0]['bgmId'])?$sqlRetrievedArray[0]['bgmId']:null);
      
//print("yes");


      $userProfileData  = [];
    $musicUrl = [];
      $userPostData = [];

      for($i=0; $i<count($sqlRetrievedArray);$i++){
      
        $userPostData[] =  $this->urlDeliveryObject->getUrl($sqlRetrievedArray[$i]['postId']);
        $musicUrl[] = !empty($sqlRetrievedArray[$i]['bgmId'])?$this->urlDeliveryObject->getUrl($sqlRetrievedArray[$i]['bgmId']):null;
        $userProfileData[]  = !empty($userProfileMetaData[$i])?$this->urlDeliveryObject->getUrl($userProfileMetaData[$i]):'#';
      }
      // echo('start');
      // print_r($userProfileData);
      // echo('end');
 
      $bgmData = [];
     // print_r($musicUrl);
      // code for create music

      for($m = 0; $m<count($sqlRetrievedArray);$m++){
        $musicTemp = '';
        $temp = $musicUrl[$m];
        if(!($temp == null)){
         
          $musicTemp .= "<audio loop class='audioClass' muted autoplay>
              <source src='$temp' type='audio/mpeg' >
          </audio>
          <button class='muteButtonStyle'>
              <img src='LOGOS/mutedAudio.png' class='muteImageStyle'>
          </button>";
        }
        
        $bgmData[] = $musicTemp;
        
        
      }

    
      

      
      
      $pageType = $this->pageType;

        for($i = 0; $i<count($sqlRetrievedArray); $i++){
         $bgm = $bgmData[$i];
        $userProfileUrl =  $userProfileData[$i];
            $userName =  $userNameArray[$i];
             $postData = $userPostData[$i];
             $postId = $sqlRetrievedArray[$i]['postId'];
             $totalLike = $totalPostLikeArray[$i];
            
             $clientLike = $postLikeArray[$i];
             $likeImage = !empty($clientLike)?'LOGOS/homeLike.png':'LOGOS/homeNotLike.png';
             $saveButton = $saveArray[$i];

            $temp =    "<div class='appendingParentContainer $pageType main-count-$this->initialTemplateCount homem-$this->homemInitialCount postm-$this->postmInitialCount  reelm-$this->reelmInitialCount post-$this->initialPostCount' style='display:flex;width:100%;height:100%;'>
        
            <div class='leftMainContainer'></div>
        
        
        <div class='centerMainContainer'>
            <div class='mainHeaderContainer'>
                <img src='$userProfileUrl' class='profilePhotoStyle'>
                <div class='profileNameStyle'>$userName</div>
            </div>
            <div class='mainBodyContainer'>
                <img src='$postData' class='mainPictureStyle'>
                $bgm            
            </div>
            <div class='mainFooterContainer'>
                   <div class='likeCommentContainer'>
                    <div class='likeButtonContainer'>
                        <img class='likeButtonStyle' src='$likeImage' data-action-id='$postId' data-like-condition='$clientLike' data-type='post'>
                         <div class='likeCountStyle'> $totalLike</div>
                      </div>
                      <div class='commentButtonContainer'>
                        <img class='commentButtonStyle' src='LOGOS/homeComment.png' data-comment-id='$postId' data-comment-type='post'>
                      </div>
                   </div>
                    
                    <div class='saveButtonContainer'>
                      $saveButton
                    </div>
            </div>
        </div>
    
        <div class='rightMainContainer'></div>
        </div>";
          $this->deliveryContent .= $temp;
          $this->initialTemplateCount++;
          $this->loadedPost++;
          $this->loadedTemplate++;
          $this->initialPostCount++;
          $this->homemInitialCount++;
          $this->postmInitialCount++;
          $this->reelmInitialCount++;
        }

     
        
      }
    }

    

    public function generatePostCollection(){
     

if($this->pageType != 'reels'){
  $sqlInitialPostCollectionCount = $this->initialPostCollectionCount-1;
  $sqlRetrievedArray = [];
  $bgmId = [];

  if($this->operation == 'myPost'){
    $stmt= $this->dbObject->prepare("SELECT postCollectionId,MAX(userId) AS userId ,MAX(bgmId) AS bgmId  FROM CrownLink_Post_Collection WHERE userId = ? GROUP BY postCollectionId ORDER BY MAX(postTime) DESC LIMIT ? OFFSET ?");
    $stmt->bind_param("sss",$this->clientUserId,$this->limitTemplate,$sqlInitialPostCollectionCount);
  }
  else if($this->operation == 'saved'){
    $stmt= $this->dbObject->prepare("SELECT postCollectionId, ownerId AS userId , bgmId  FROM CrownLink_Save_PostCollection WHERE clientUserId = ? ORDER BY postedTime DESC LIMIT ? OFFSET ?");
    $stmt->bind_param("sss",$this->clientUserId,$this->limitTemplate,$sqlInitialPostCollectionCount); 
  }
  else{
    $stmt= $this->dbObject->prepare("SELECT postCollectionId,MAX(userId) AS userId ,MAX(bgmId) AS bgmId  FROM CrownLink_Post_Collection GROUP BY postCollectionId ORDER BY MAX(postTime) DESC LIMIT ? OFFSET ?");
    $stmt->bind_param("ss",$this->limitPostCollectionTemplate,$sqlInitialPostCollectionCount);
  }

  $stmt->execute();

  $temp = $stmt->get_result();

  while($tempResult = $temp->fetch_assoc()){
    $sqlRetrievedArray[] = $tempResult;
  }

  $stmt->close();

  $temp->free_result();


  // code to find the Save
  $saveArray = [];
  for($i=0;$i<count($sqlRetrievedArray);$i++){
    $postCollectionId = $sqlRetrievedArray[$i]['postCollectionId'];
    $postCollectionOwnerId = $sqlRetrievedArray[$i]['userId'];
    $bgmIds = $sqlRetrievedArray[$i]['bgmId'];
    $stmt = $this->dbObject->prepare("SELECT clientUserId  FROM CrownLink_Save_PostCollection WHERE postCollectionId = ? AND clientUserId = ?");
  $stmt->bind_param("ss",$postCollectionId,$this->clientUserId);
  $stmt->execute();
  $tempResult = $stmt->get_result();
  $res = $tempResult->fetch_assoc();
  $saveArray[] = !empty($res['clientUserId'])?"<img class='saveButtonStyle' data-condition='1' data-item-id='$postCollectionId' data-bgm-id='$bgmIds' data-owner-id='$postCollectionOwnerId' data-item-type='postCollection' src='LOGOS/homeSave.png'>":" <img class='saveButtonStyle' data-condition='0' data-item-id='$postCollectionId' data-bgm-id='$bgmIds' data-owner-id='$postCollectionOwnerId' data-item-type='postCollection' src='LOGOS/homeNotSave.png'>";
  }
 
  // code to find the Save



  $totalLike = [];
  $clientLike = [];

  for($i=0; $i<count($sqlRetrievedArray);$i++){
    $sqlStmt3 = $this->dbObject->prepare("SELECT COUNT(CASE WHEN likedUserId = ? THEN 1 END) AS clientLike , COUNT(*) AS totalLike FROM CrownLink_Post_Collection_Like WHERE postCollectionId = ?");
    $sqlStmt3->bind_param("ss",$this->clientUserId,$sqlRetrievedArray[$i]['postCollectionId']);
    $sqlStmt3->execute();
    $partialResult = $sqlStmt3->get_result();
    $temp = $partialResult->fetch_assoc();
    $clientLike[] = !empty($temp['clientLike'])?$temp['clientLike']:0;
    $totalLike[] = !empty($temp['totalLike'])?$temp['totalLike']:0;
  }

  
 
 // NOTE HERE IS BGM ID RETRIEVED CODE IF ANY ISSUE CLICK GIT AND RESTORE

 // print_r($bgmId);

  


  



  $userNameData = [];
  $bgmData = [];
  $userProfileData = [];
 

 foreach($sqlRetrievedArray as $temps){


  $stmt = $this->dbObject->prepare("SELECT userName,profileData FROM Authorization WHERE userId = ?");

 $stmt->bind_param("s",$temps['userId']);

 $stmt->execute();

 $tempResult = $stmt->get_result();

 $temp = $tempResult->fetch_assoc();


 $userNameData[] = $temp['userName'];
 $userProfileData[] = !empty($temp['profileData'])?$this->urlDeliveryObject->getUrl($temp['profileData']):'#';
 $bgmData[] = !empty($temps['bgmId'])?$this->urlDeliveryObject->getUrl($temps['bgmId']):null;


 }

 $postDataArray = [];

 
 foreach($sqlRetrievedArray as $temp){
  $temps = [];
  $sqlStmt = $this->dbObject->prepare("SELECT postId FROM CrownLink_Post_Collection WHERE postCollectionId = ?");
  $sqlStmt->bind_param("s",$temp['postCollectionId']);
  $sqlStmt->execute();
  $tempss =  $sqlStmt->get_result();
  while($tempsss = $tempss->fetch_assoc()){
    $temps[] = $this->urlDeliveryObject->getUrl($tempsss['postId']);
  }
  $postDataArray[] = $temps;
 }


 

$audioData = [];

foreach($bgmData as $varia){
  $audioData[] = !empty($varia)?"<audio loop class='audioClass' muted autoplay>
  <source src='$varia' type='audio/mpeg' >
</audio>
<button class='muteButtonStyle'>
  <img src='LOGOS/mutedAudio.png' class='muteImageStyle'>
</button>":'';
}


 

$overallButton = [];

for($i=0;$i<count($sqlRetrievedArray);$i++){
  $tempResult = "";
 
  $idName = $sqlRetrievedArray[$i]['postCollectionId'];
  
  for($j=0;$j<count($postDataArray[$i]);$j++){
    $active = '';
    if($j == 0){
      $active = "class='active'";
    }
    else{
      $active = '';
    }
    $temp = "<button id='postCollectionToggleButton' type='button' data-bs-target='#$idName' data-bs-slide-to='$j' $active aria-current='true' aria-label='Slide $j' style='height:7px;width:7px;border-radius:50%;'></button>";
     $tempResult .= $temp;
  }
  $overallButton[] = $tempResult;
}





$overallImage = [];

for($i=0;$i<count($sqlRetrievedArray);$i++){
$tempResult = "";

for($j=0;$j<count($postDataArray[$i]);$j++){
  $active = '';
  if($j==0){
    $active = 'active';
  }
  $url = $postDataArray[$i][$j];

   $temp = " <div class='carousel-item $active' style='height:100%;width:100%;'>
        <img src='$url' class='d-block w-100' alt='...' style='object-fit:cover;height:100%;'>
        <div class='carousel-caption d-none d-md-block'>
        </div>
      </div>";

      $tempResult .= $temp;

}
$overallImage[] = $tempResult;
}




$pageType = $this->pageType;
for($i=0;$i<count($sqlRetrievedArray);$i++){
$clientLikes = $clientLike[$i];
$likeImage = !empty($clientLikes)?'LOGOS/homeLike.png':'LOGOS/homeNotLike.png';
$totalLikes = $totalLike[$i];
$audio = $audioData[$i];
$name = $userNameData[$i];
$profile = $userProfileData[$i];
$button = $overallButton[$i];
$image = $overallImage[$i];
$id = $sqlRetrievedArray[$i]['postCollectionId'];
$saveButton = $saveArray[$i];
$temp = "
<div class='appendingParentContainer $pageType main-count-$this->initialTemplateCount homem-$this->homemInitialCount postm-$this->postmInitialCount  reelm-$this->reelmInitialCount postCollection-$this->initialPostCollectionCount' style='display:flex;width:100%;height:100%;'>
    
    <div class='leftMainContainer'></div>


<div class='centerMainContainer'>
    <div class='mainHeaderContainer'>
        <img src='$profile' class='profilePhotoStyle'>
        <div class='profileNameStyle'>$name</div>
    </div>
    <div class='mainBodyContainer'>
      <div id='$id' class='carousel slide' style='height:100%;width:100%;'>
    <div class='carousel-indicators' style='bottom:0;'>
     $button
    </div>
    <div class='carousel-inner' style='height:100%;width:100%;'>
      $image
      $audio
    </div>
    <button class='carousel-control-prev' type='button' data-bs-target='#$id' data-bs-slide='prev'>
      <span class='carousel-control-prev-icon' aria-hidden='true'></span>
      <span class='visually-hidden'>Previous</span>
    </button>
    <button class='carousel-control-next' type='button' data-bs-target='#$id' data-bs-slide='next'>
      <span class='carousel-control-next-icon' aria-hidden='true'></span>
      <span class='visually-hidden'>Next</span>
    </button>
  </div>       
    </div>
    <div class='mainFooterContainer'>
           <div class='likeCommentContainer'>
            <div class='likeButtonContainer'>
               <img class='likeButtonStyle' src='$likeImage' data-action-id='$id' data-like-condition='$clientLikes' data-type='postCollection'>
                     <div class='likeCountStyle'> $totalLikes</div>
              </div>
              <div class='commentButtonContainer'>
                <img class='commentButtonStyle' src='LOGOS/homeComment.png' data-comment-id='$id' data-comment-type='postCollection'>
              </div>
           </div>
            
            <div class='saveButtonContainer'>
              $saveButton
            </div>
    </div>
</div>

<div class='rightMainContainer'></div>
</div>
";

$this->deliveryContent .= $temp;
      $this->initialTemplateCount++;
      $this->loadedPostCollection++;
      $this->loadedTemplate++;
      $this->initialPostCollectionCount++;
      $this->homemInitialCount++;
      $this->postmInitialCount++;
      $this->reelmInitialCount++;
}

}

 }
}

//$input = $_POST[''];







$initialTotalTemplate = !empty($_POST['initialTotalCount'])?$_POST['initialTotalCount']:null;
$requestTotalTemplate = !empty($_POST['totalTemplateCount'])?$_POST['totalTemplateCount']:null;
$totalClientPostTemplate = !empty($_POST['initialPostCount'])?$_POST['initialPostCount']:null;
$totalClientPostCollectionTemplate = !empty($_POST['initialPostCollectionCount'])?$_POST['initialPostCollectionCount']:null;
$totalClientReelsTemplate = !empty($_POST['initialReelsCount'])?$_POST['initialReelsCount']:null;
$userId = !empty($_POST['userId'])?$_POST['userId']:null;
$pageType = !empty($_POST['pageType'])?$_POST['pageType']:null;
$operation = !empty($_POST['operation'])?$_POST['operation']:null;
$homemInitialCount = !empty($_POST['initialHomemCount'])?$_POST['initialHomemCount']:null;
$PostmInitialCount = !empty($_POST['initialPostmCount'])?$_POST['initialPostmCount']:null;
$ReelmInitialCount = !empty($_POST['initialReelmCount'])?$_POST['initialReelmCount']:null;

if($condition != null){

  $object1 = new ContentGenerate($initialTotalTemplate,$requestTotalTemplate,$homemInitialCount,$PostmInitialCount,$ReelmInitialCount,$totalClientPostTemplate,$totalClientPostCollectionTemplate,$totalClientReelsTemplate,$userId,$pageType,$operation,new UrlDelivery());
$object1->generatePost();
$object1->generatePostCollection();
$object1->generateReels();

if($object1->loadedTemplate == 0){
  $result = json_encode(['totalDeliveryBox'=>0]);
}
else{
$result = json_encode([
  'deliveryContent'=>$object1->deliveryContent,
  'totalDeliveryBox'=>$object1->loadedTemplate,
  'totalPost'=>$object1->loadedPost,
  'totalPostCollection'=>$object1->loadedPostCollection,
  'totalReels'=>$object1->loadedReels,
  'currentPage'=>$object1->pageType
]);
}



echo($result);

}

/*

$object1 = new ContentGenerate(1,1,1,1,5000,'12345','post','myPost',new UrlDelivery());
//$object1->generateReels();

//



$object1->generatePost();
//$object1->generatePostCollection();



echo($object1->deliveryContent);

echo("Loaded Template : ".$object1->loadedTemplate);
echo("Total Reel Box ".$object1->loadedReels);
echo("Total Post Box".$object1->loadedPost);
echo("Total Post Collection".$object1->loadedPostCollection);

*/