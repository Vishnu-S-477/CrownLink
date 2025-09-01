<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup3</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/FrontendAuthSignup3.css">
   
</head>
<body>
    <main class="formContainer">
        <div class="headerStyle">Signup</div>
       <input type="number" class="inputFieldPhoneNumber"  placeholder="Enter Mobile Number" value="<?php echo(isset($_SESSION['mobileNumber'])?$_SESSION['mobileNumber']:""); ?>">
       <span style="margin-bottom:15px;"class="phoneNumberErrorDisplay"></span>

       <input type="email" class="inputFieldEmailId" placeholder="Enter EmailId" value="<?php echo(isset($_SESSION['emailId'])?$_SESSION['emailId']:""); ?>">
       <span style="margin-bottom:15px;" class="emailIdErrorDisplay"></span>

       <input type="date" class="inputFieldDOB" placeholder="Date Of Birth" value="<?php echo(isset($_SESSION['dob'])?$_SESSION['dob']:""); ?>">
       <span style="margin-bottom:15px;" class="dobErrorDisplay"></span>

      

      <div class="buttonContainer">
        <button class="prevButton">Previous</button>
        <button class="nextButton">Next</button>
      </div>
        
    </main>
</body>
<script src="../js/FrontendAuthSignup3.js"></script>
<script>
  <?php 
    if(!empty($_SESSION['Signup3NoData'])){
        echo("alert('Some Input Field are Missing');");
        unset($_SESSION['Signup3NoData']);
    }

    if(!empty($_SESSION['mobileNumberExist'])){
      echo("alert('mobile Number Already Exist');");
      unset($_SESSION['mobileNumberExist']);
  }

  if(!empty($_SESSION['emailIdExist'])){
    echo("alert('emailId Already Exist');");
    unset($_SESSION['emailIdExist']);
}


    
    ?>
</script>
</html>