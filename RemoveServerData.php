<?php
class Destroyer{

    public $tempPAth = __DIR__.'/TEMP/';
    public $finalPath = __DIR__.'/FinalUpload/';
    private $userId = null;
    public function __construct($userId){
       $temp = str_replace(' ','',$userId);
        $temp2 = preg_replace('/[^A-Za-z0-9 ]/', '', $temp);
        $this->userId = $temp2;
       $this->destroyTempDirectory();
       $this->destroyFinalDirectory();
       
    }

    private function destroyTempDirectory(){
        foreach(glob($this->tempPAth.'/*') as $file){
          if(preg_match("/^$this->userId/",basename($file))){
            is_file($file)?unlink($file):rmdir($file);
           }
         
        }
    }

    private function destroyFinalDirectory(){
      foreach(glob($this->finalPath.'/*') as $file){
        if(preg_match("/^$this->userId/",basename($file))){
          is_file($file)?unlink($file):rmdir($file);
         }
      }
      echo("success destroyed");
    }
   
}

$rawData = !empty($_POST['destroy'])?true:false;
$userId = !empty($_POST['userId'])?$_POST['userId']:null;

if($rawData){
    new Destroyer($userId);
}
