<?php
session_start();


if(!(!empty($_SESSION['firstName']) && !empty($_SESSION['lastName']) && !empty($_SESSION['userId']))){
    $_SESSION['Signup1NoData'] = 'yes';
    header("Location:../FrontendAuthentication/Signup1.php");
    die();
}

if(!(!empty($_SESSION['firstPassword']) && !empty($_SESSION['lastPassword']))){
    $_SESSION['Signup2NoData'] = 'yes';
    header("Location:../FrontendAuthentication/Signup2.php");
    die();
}


if(!(!empty($_SESSION['mobileNumber']) && !empty($_SESSION['emailId']) && !empty($_SESSION['dob']))){
    $_SESSION['Signup3NoData'] = 'yes';
    header("Location:../FrontendAuthentication/Signup3.php");
    die();
}

if(!(!empty($_SESSION['gender']))){
    $_SESSION['Signup4NoData'] = 'yes';
    header("Location:../FrontendAuthentication/Signup4.php");
    die();
}

header("Location:Signup.php");

