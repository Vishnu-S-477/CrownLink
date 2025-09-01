<?php

class Logout{
    public function __construct(){
        $this->logout();
    }

    private function logout(){
        setcookie("userId","",time() - 5600,"/","",true,true);
        setcookie("userName","",time() - 5600,"/","",true,true);
        setcookie("accessToken","",time() - 5600,"/","",true,true);
        setcookie("referenceToken","",time() - 5600,"/","",true,true);
        echo("Logout");
    }

}

$flag = !empty($_POST['Logout'])?true:false;

if($flag){
    new Logout();
}