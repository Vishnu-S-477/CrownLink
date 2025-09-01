<?php
session_start();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup1</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet">
    <link href="../css/FrontendAuthSignup1.css" rel="stylesheet">
</head>
<body>
    <main class="formContainer">
        <div class="headerStyle">Sign Up</div>
       <input type="text" class="fnameInputField" placeholder="First Name" value="<?php echo(isset($_SESSION['firstName'])?$_SESSION['firstName']:""); ?>">
       <span style="margin-bottom:14px;"class="firstNameErrorDisplay"></span>

       <input type="text" class="lnameInputField" placeholder="Last Name" value="<?php echo(isset($_SESSION['lastName'])?$_SESSION['lastName']:""); ?>">
       <span style="margin-bottom:14px;" class="lastNameErrorDisplay"></span>

       <input type="text" class="userIdInputField" placeholder="User Id" value="<?php echo(isset($_SESSION['userId'])?$_SESSION['userId']:""); ?>">
       <span style="margin-bottom:14px;" class="userIdErrorDisplay"></span>

       <button class="nextButton">Next</button>
        <div class="loginAcknowContainer">
            <div class="loginAcknow">Already have an account ?</div>
            <div class="loginText">Log in</div>
        </div>
    </main>
</body>
<script src="../js/FrontendAuthSignup1.js">

</script>
<script>
    <?php 
    if(!empty($_SESSION['Signup1NoData'])){
        echo("alert('Some Input Field are Missing');");
        unset($_SESSION['Signup1NoData']);
    }

    if(!empty($_SESSION['userIdExist'])){
        echo("alert('User Id Already Exist');");
        unset($_SESSION['userIdExist']);
    }
    

   
    ?>




</script>
</html>