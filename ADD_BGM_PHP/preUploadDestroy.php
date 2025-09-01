<?php
include '../database.php';
include '../API_CONTROL/API_CONTROL.php';
class PreUploadDestroy{
   private $dir = __DIR__.'/../ADD_BGM/';
   private $userId = null;

   public function __construct($userId){
      $API_OBJECT = new API_CONTROL();
        if(!($API_OBJECT->verifyUser())){
          die('Bad_Request');
        }
    $temp = str_replace(' ','',$userId);
    $temp2 = preg_replace('/[^A-Za-z0-9 ]/', '', $temp);
    $this->userId = $temp2;
    $this->removePrevoiusFiles();
   }

   public function removePrevoiusFiles(){
    foreach(glob($this->dir.'/*') as $file){
      //  if(preg_match("/^$this->userId/",basename($file))){
      //   is_file($file)?unlink($file):rmdir($file);
      //  }
    }
    echo('success destroy');
   }
}

$flag = $_POST['destroy'];

if(!empty($flag)){
   $classObject = new PreUploadDestroy($_POST['userId']);
}

