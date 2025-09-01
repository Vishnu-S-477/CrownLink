<?php 
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
include 'database.php';
include 'UrlDeliveryDriver.php';
include 'BackendContentGeneration/contentGenerate.php';
include 'TokenAuthentication/TokenVerify.php';
include 'TokenAuthentication/TokenGenerate.php';
include 'securityCheck.php';
new SecurityCheck(DatabaseConnection::connection(),new TokenVerify(DatabaseConnection::connection()));

$object1 = new ContentGenerate(1,5,1,1,1,1,1,1,$_COOKIE['userId'],'home',null,new UrlDelivery());


$object1->generatePost();
$object1->generatePostCollection();
$object1->generateReels();

$result = json_encode([
  'deliveryContent'=>$object1->deliveryContent,
  'totalDeliveryBox'=>$object1->loadedTemplate,
  'totalPost'=>$object1->loadedPost,
  'totalPostCollection'=>$object1->loadedPostCollection,
  'totalReels'=>$object1->loadedReels
]);









?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CrownLink</title>
    <link rel="icon" type="image/x-icon" href="LOGOS/sscreenlogo.png">
    <link rel="stylesheet" href="css/indexHeader.css">
    <link rel="stylesheet" href="css/sideBar.css">
    <link rel="stylesheet" href="css/indexMain.css">
    <link rel="stylesheet" href="css/fileUpload.css">
    <link rel="stylesheet" href="css/DownLoadProgress.css">
    <link rel="stylesheet" href="css/profileModify.css">
    <link rel="stylesheet" href="css/deleteWarningCard.css">
    <link rel="stylesheet" href="css/comment.css">
    <link rel="stylesheet" href="css/designCard.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body style="border:0;margin:0;padding:55px 0px 0px 0px;box-sizing:border-box;background-color:white;">
    
    <header id="header">
        <div id="leftContainer">
            <div class="hamburgerContainer"><img src="LOGOS/hamburger.png" class="hamburgerStyle"></div>
            <picture>
                <source media="(min-width:576px)" srcset="LOGOS/lscreenlogo.png">
                <source media="(max-width:575px)" srcset="LOGOS/sscreenlogo.png">
                <img src="LOGOS/froontlogo.png" class="logoStyle">
             </picture>
        </div>
        <div id="centerContainer">
            
<!--
<div class="searchInputContainer">
                <input type="text" class="inputFieldStyle" placeholder="search Here">
                <img src="LOGOS/searchlogo.png" class="searchBarStyle">
            </div>        
-->
        </div>
        <div id="rightContainer">
            <div class='uploadIconButtonContainer'>
            <img class="uploadButtonStyle" src='LOGOS/uploadIcon.png'>
            </div>
            <img class="logoutButton" src="LOGOS/logoutLogo.png">
        </div>
    </header>
    
<!---->
<aside class="parentFileUploadContainer">


<div class="centerBox">
    <div class="closeButtonContainer container1"><img src="LOGOS/closeButton.png" class="closeButtonStyle"></div>
    <div class="reelsPostContainer">
        
   <div class="reelsContainer">
    <div class="reelsImageContainer">
        <img src="LOGOS/reels.png" class="reelsImageStyle">
    </div>
    <div class="reelsHeading">Reels</div>
   </div>


    <div class="redirectPostContainer">
        <div class="redirectPostImageContainer">
            <img src="LOGOS/post.png" class="redirectPostImageStyle">
        </div>
        <div class="postHeading">Post</div>
    </div>
    </div>

    <div class="uploadContainerCover">
        <div class="uploadContainer">
            <div class="reelSelectedAcknow">Reel Name:<span class="reelFileName">No Reel Selected </span></div>
            <div class="reelUploadButtonContainer"><button class="reelUploadButton">UPLOAD REEL</button></div>
        </div>
    </div>
   
</div>





<!--this html code for DownLoad Button Popup-->
<div class="ProgressBarDetailContainer">
        <img src="LOGOS/minimize.png" class="minimizeStyle" title="Minimize">
       <div class="percentageNumber"><span class="dynamicBar">0</span>%</div>
       <div class="progressStatus"> P R O C E S S I N G</div>
       <div class="progressBarContainer">

        <div class="progressBar">
         <span class="progressColor"></span>
        </div>
        
       </div>
    </div>

<!---->



<!--Below code is for POST UPOAD UI-->

<div class="centerBox2">
<img src="LOGOS/backIcon.png" class="backIconStyle">
<div class="closeButtonContainer container2"><img src="LOGOS/closeButton.png" class="closeButtonStyle"></div>
    <div class="postMultiPostContainer">
        
   <div class="postContainer">
    <div class="postImageContainer">
        <img src="LOGOS/postIcon.png" class="postImageStyle">
    </div>
    <div class="postHeading">Single Post</div>
   </div>


    <div class="multiPostContainer">
        <div class="multiPostImageContainer">
            <img src="LOGOS/postIcon.png" class="multiPostImageStyle">
        </div>
        <div class="postHeading">Post Collection</div>
    </div>
    </div>

    <div class="uploadContainerCover2">
        <div class="uploadContainer2">


           <div class="postNameDisplayContainer">
            <div class="postSelectedAcknow">Post Name:</div>
            <div class="postFileName">No Post Selected </div>
           </div>



           <div class="addBGMContainer">
            <button class="addBGMButton">ADD BGM</button>
            
            <div class="BGMNameStyle">No BGM Selected</div>
           </div>


           <div class="uploadButtonContainer">
            <button class="postUploadButton">UPLOAD POST</button>
           </div>



        </div>
    </div>
   
</div>




<!--Delete Warning Card-->
<div class="deleteAlertParentBox">
        <div class="alertBox">
           <div class="heading"> <div class="titleStyle">Warning</div><img src="LOGOS/warning.png" class="titleImageStyle"></div>
           <h4><span style="color:red">Deleting</span> this file is permanent. Are you sure you want to continue?</h4>
           <div class="buttonsContainer">
            <button class="noButton">Definitely Not</button>
            <button class="yesButton">Damm Sure</button>
           </div>
        </div>
</div>

<!--Delete Warning Card-->


<!--Comment Card-->
<div class="commentWrapperContainer">
        <div class="closeCommentButton">X</div>
        <div class="commentParentMainCotainer">
            <div class="commentheaderContainer">Comment</div>
    
            <div class="commentMainContainer">
    

    
            </div>
            
            <div class="commentfooterContainer">
                <input type="text" class="commentinputElement" placeholder="Type Something">
                <div class="commentsendIconContainer">
                    <img src="LOGOS/sendIcon.png" class="commentsendIconStyle">
                </div>
            </div>
         
        </div>
    </div>
<!--Comment Card-->

<!--upload design card-->
<div class="designCard">
       <img  class='designCardImage'>
       <span class='designCardContent'>Upload Completed</span>
    </div>
<!--upload design card-->


<input type="file" class="actualFileInputField" style="display:none;" multiple>
<input type="file" class="profileFileUpload" style="display:none;">
</aside>
<!---->

    <aside class="sideBarContainer">
        <div class="homeContainer home">
            <img src="LOGOS/home.png" class="sidebarComponentImage home" data-page-type='home'>
            <div>Home</div>
        </div>

        <div class="sideBarPostContainer post">
            <img src="LOGOS/post.png" class="sidebarComponentImage" data-page-type='post'>
            <div>Post</div>
        </div>

        <div class="createContainer create">
        <img src="LOGOS/create.png" class="sidebarComponentImage" data-page-type='create'>
            <div>Upload</div>
        </div>

        <div class="sideBarReelsContainer reels">
            <img src="LOGOS/reels.png" class="sidebarComponentImage" data-page-type='reels'>
            <div>Reels</div>
        </div>

        

        <div class="profileContainer account">
            <img src="LOGOS/profile.png" class="sidebarComponentImage" data-page-type='account'>
            <div>Account</div>
        </div>
        <div></div>
    </aside>





<!---->
    <main class="mainContainer"></main>  
    <main class="postMainContainer"></main>  
    <main class="reelMainContainer"></main>

    <main class="accountPostMainContainer"></main>
    <main class="accountReelMainContainer"></main>


<!---->
    <input type='file' style="display:none" class="addRemoveBgm">
<input style="display:none" type="text" class="hiddenInput">
    <div class="accountMainContainer">
        <div class='accountCloseButton'>X</div>
    <div class="headerClass">
        <div class="profileNameClass">
            <div class="profileImageContainer">
                <img  class="profileImageStyle" style="object-fit:cover">
                <img src="LOGOS/changeProfileIcon.png" class="profileEditIcon">
            </div>

            <div class="profileNameUserIdClass">

            <div class="userNameContainer">  <img class="userNameEditIcon" src="LOGOS/editIcon.png">userName : <span class="userNameStyle"></span>
                <div class="userNameInputContainer">
                    <input type="text" class="userNameInput" placeholder="enter userName">
                    <span class="userNameFeedBack"></span>
                </div>
            </div>

            <div class="userIdContainer" > <img class="userIdEditIcon" src="LOGOS/editIcon.png">userId : <span class="userIdStyle"></span>
            <div class="userIdInputContainer">
                <input type="text" class="userIdInput" placeholder="enter userId">
                <span class="userIdFeedBack"></span>
            </div>
        </div>
            </div>


        </div>
        <div class="saveCancelButtonContainer">
            <div class="buttonContainer">
                <button class="cancelButton">cancel</button>
                <button class="saveButton">save</button>
            </div>
        </div>
</div>

<div class="mainWrapper">
  <div class="accountContentContainer">
    <div class="headerOption">

      <div class="myPostOption">
        <div class="initialMyPostWrapper">
          <img src="LOGOS/postViews.png" class="initialPostImageStyle">
        <div>MY POSTS</div>
        </div>
      </div>

      <div class="savedOption">
       <div class="initialSaveWrapper">
        <img src="LOGOS/greysaveicon.png" class="initialSaveImageStyle">
        <div>SAVED</div>
       </div>
      </div>


    </div>

   <div class="finalReelsPostOption">

    <div class="finalPostViewOption">
    <div class="finalPostWrapper">
      <img src="LOGOS/postIcon.png" class="finalPostImageStyle">
    <div>POST</div>
    </div>
    </div>
    <div class="finalReelsViewOption">
      <div class="finalReelsWrapper">
        <img src="LOGOS/reelsIcon.png" class="finalReelsImageStyle">
      <div>REELS</div>
    </div>

   </div>

  </div>

  <main class="mainTemplateContainer">
   <div class='ownPostParentContainer'></div>

   <div class='savedPostParentContainer'></div>

   <div class='ownReelsParentContainer'></div>
   
   <div class='savedReelsParentContainer'></div>



  </main>
</div>

 
    </div>

</div>

<!---->
   
</body>

<script src="js/userData.js"></script>
   <script>
   
     const userClass =  new ClientData('<?php echo($_COOKIE['userName']); ?>','<?php  echo($_COOKIE['userId']);?>');
   </script>
   <script src="js/likeUnlike.js"></script>
   <script>
    let likeUnlikeClassObject = new LikeToggle();
    
   </script>

  
   
   <script src="js/lazyLoading.js"></script>
   <script src="js/contentGetReceiver.js"></script>
<script> 
    let homePageMainContainer = document.querySelector('.mainContainer');
    let postPageMainContainer = document.querySelector('.postMainContainer');
    let reelPageMainContainer = document.querySelector('.reelMainContainer');
    let accountPage = document.querySelector('.accountMainContainer');



    let accountPostMainContainer = document.querySelector('.accountPostMainContainer');
    let accountReelMainContainer = document.querySelector('.accountReelMainContainer');


   
</script>

<script src="js/contentManagement.js"></script>
<script>
    let contentManagement = new ContentManagement();
   
    contentManagement.addEvents();
    let result = <?php echo($result);?>;
    contentManagement.totalHomeTemplate += result.totalDeliveryBox;
    contentManagement.currentPage = 'home';
    homePageMainContainer.insertAdjacentHTML('beforeend',result.deliveryContent);
    const lazyLoadingObject = new LazyLoading();
    lazyLoadingObject.currentPage = 'home';
    lazyLoadingObject.getData(result.totalDeliveryBox,result.totalPost,result.totalPostCollection,result.totalReels);
    const fetchClassObject = new GetContent();

</script>
<script src="js/autoPlayPause.js"></script>
<script>
    let objectMute = new AutoPlayPause();
    contentManagement.currentPage = 'home';
    contentManagement.IsHomeEventAdd = true;
    objectMute.activate();
</script>


<script>
    ownPostParentContainer = document.querySelector('.ownPostParentContainer');
    ownReelsParentContainer = document.querySelector('.ownReelsParentContainer');
    savedPostParentContainer = document.querySelector('.savedPostParentContainer');
    savedReelsParentContainer = document.querySelector('.savedReelsParentContainer');
    </script>

   

    

<script src="js/indexHeader.js"></script>
<script src="js/sideBar.js"></script>
<script src="js/indexLike.js"></script>
<script src="js/fileUpload.js"></script>
<script src="js/DownLoadProgress.js"></script>
<script src='js/profileModify.js'></script>
<script src='js/lazyLoadingAccount.js'></script>
<script>
    let accountObject = new Account();
    accountObject.addEvents();
    let deleteClassObject = new AddRemoveItem();
    deleteClassObject.events();
    let lazyLoad2Object = new LazyLoadingAccount();
</script>
<script src='js/save.js'></script>
<script>
    let saveClassObject = new Save();
</script>
<script src='js/accountReelPostPlay.js'></script>
<script>
    let savedPostPlay = new AccountReelPostPlay();
</script>
<script src="js/removeData.js"></script>
<script>
    const removeDataObject = new RemoveData();
</script>
<script src="js/removeAddBgm.js"></script>

<script>
    const removeAddBgmObject = new RemoveAddBgm();
</script>

<script src="js/deleteWarningCard.js"></script>
<script>
    const confirmDeleteObject = new deleteWarning();
</script>

<script src='js/comment.js'></script>
<script>
    let commentObject = new commentClass();
</script>

<script src='js/designCard.js'></script>

<script>
    let designCardObject = new DesignCard();
</script>

<script src="js/logout.js"></script>

<script>
 let logoutObject = new Logout();
    </script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

</html>