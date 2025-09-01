<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup4</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/FrontendAuthSignup4.css">
</head>
<body>
    <main class="formContainer" style="color:gray;">
        <input type="file" id="hiddenInputField" style="display:none;">
        <div class="headerStyle">Signup</div>
       <div class="genderTitleStyle">Select Gender</div>
        <div class="iconContainer">
           <div class="boySpecificContainer">
            <img src="../LOGOS/boyIcon.jpg" class="boyIconStyle">
            <span class="boyIconNotify">Selected</span>
           </div>
           <div class="girlSpecificContainer">
            <img src="../LOGOS/girlIcon.jpg" class="girlIconStyle">
            <span class="girlIconNotify">Selected</span>
           </div>
        </div>
<div style="color:#540cc7">Upload Profile (optional)</div>
        <div class="photoOptionContainer">
            <div class="photoOptions">
                <img src="../LOGOS/images.jpg" class="galleryPhotoStyle">
                <div class="webphotoContainer">
                    <img src="../LOGOS/cameraLogo.png" id="webCameraOn" style="height:40px;width:40px;border-radius:50%;cursor:pointer;"> 
                    <button id="captureId" disabled style="height:40px;width:40px;border:none;border-radius:50%;"><img src="../LOGOS/captureLogo.png"  style="height:40px;width:40px;border-radius:50%;cursor:pointer;"></button>
                </div>
            </div>
           
            <div class="photoContainer">
                <div class="videoStreamContainer"><video class="videoStream"  autoplay></video>
                <div class="videoStreamCloseButton">x</div>
                </div>
               <div class="webImageViewContainer" >
                    <img class="webCameraCapturedImage">
                    <div class="webViewCloseButton">x</div>
            </div>
            </div>
        </div>

      <div class="buttonContainer">
        <button class="prevButton">Previous</button>
        <button class="nextButton">Create Account</button>
      </div>
     
    </main>

    <canvas id="canvas" height="110" width="110" style="border-radius:50%; position:fixed;top:0px; left:0px;"></canvas>
</body>

<script src="../js/FrontendAuthSignup4.js"></script>

<script>
   
  
    const savedGender = "<?php echo(isset($_SESSION['gender'])?$_SESSION['gender']:null); ?>";

    if(savedGender){
        genderClassobject.gender = savedGender;
        genderClassobject.serverReturnGender(savedGender);
    }
    const base64data = "<?php echo(!empty($_SESSION['profileData'])?$_SESSION['profileData']:null); ?>";
    profileClassObject.serverProfileDisplay(base64data);
</script>
 
<script>
   
   
</script>
<script>
         <?php 
    if(!empty($_SESSION['Signup4NoData'])){
        echo("alert('Select The Gender');");
        unset($_SESSION['Signup4NoData']);
    }

    
    
    ?>
</script>
</html>