<?php

class removeMinioFile{
   private $removeCommand = 'mc rm --recursive --force';
   private $configuration = 'ALIAS/demo1/';
   private $fileName = null;

   public function __construct($fileName){
    $this->fileName = trim($fileName);
    $this->performDelete();
   }

   private function performDelete(){
    $command = $this->removeCommand.' '.$this->configuration.$this->fileName;
    exec($command,$output,$returnCode);
    if($returnCode === 0){
        echo('successfully File Removed');
    }
    else{
        echo('issue in file removal Process');
    }
   }

}








