<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup2</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/FrontendAuthSignup2.css">
   
</head>
<body>
    <main class="formContainer">
        <div class="headerStyle">Signup</div>
       <input type="password" class="inputFieldPassword1" placeholder="Enter Password" value="<?php echo(isset($_SESSION['firstPassword'])?$_SESSION['firstPassword']:""); ?>">
       <span style="margin-bottom:15px;"class="firstNameErrorDisplay"></span>

       <input type="password" class="inputFieldPassword2" placeholder="Confirm Password" value="<?php echo(isset($_SESSION['lastPassword'])?$_SESSION['lastPassword']:""); ?>">
       <span style="margin-bottom:15px;" class="lastNameErrorDisplay"></span>

      

      <div class="buttonContainer">
        <button class="prevButton">Previous</button>
        <button class="nextButton">Next</button>
      </div>
        
    </main>
</body>
<script src="../js/FrontendAuthSignup2.js"></script>
<script>
   <?php 
    if(!empty($_SESSION['Signup2NoData'])){
        echo("alert('Some Input Field are Missing');");
        unset($_SESSION['Signup2NoData']);
    }
    ?>
</script>
</html>