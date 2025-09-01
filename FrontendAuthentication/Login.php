<?php
session_start();

include '../TokenAuthentication/TokenVerify.php';
include '../TokenAuthentication/TokenGenerate.php';
include '../database.php';
include '../securityCheckLogin.php';
new SecurityCheck(DatabaseConnection::connection(),new TokenVerify(DatabaseConnection::connection()));


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet">
    <link href="../css/Login.css" rel="stylesheet">
</head>
<body>
    <main class="formContainer">
        <div class="headerStyle">Login</div>
       <input type="text" class="inputField" placeholder="userid ,email ,mobilenumber" value="<?php echo(!empty($_SESSION['identifiers'])?$_SESSION['identifiers']:''); ?>">
       <span style="margin-bottom:14px;"class="inputErrorDisplay"></span>

       <input type="password" class="passwordField" placeholder="enter password" value="<?php echo(!empty($_SESSION['wrongPassword'])?$_SESSION['wrongPassword']:''); ?>">
       <span style="margin-bottom:14px;" class="passwordErrorDisplay"></span>

       

       <button class="loginButton">Login</button>
        <div class="loginAcknowContainer">
            <div class="signupAcknow">New User?</div>
            <div class="signupText">Sign Up</div>
        </div>
    </main>
</body>
<script src="../js/FrontendAuthLogin.js"></script>
<script>
    let wrongPasswordFlag = "<?php echo(!empty($_SESSION['incorrectPassword'])?'yes':'no'); ?>";
    <?php session_unset(); ?>
    if(wrongPasswordFlag == 'yes'){
        wrongPassword();
    }
</script>
</html>