<?php

class UrlDelivery {
  
    public $pythonPath = "C:\\Users\\Vishnu S\\AppData\\Local\\Programs\\Python\\Python313\\python.exe";  
    
   
    public $pythonScriptPath = "D:\\Development\\BackendURLDelivery\\miniopython.py";

    public function getUrl($fileName) {
        
        $command = "\"{$this->pythonPath}\" \"{$this->pythonScriptPath}\" " . escapeshellarg($fileName);
       
        $output = shell_exec($command);
        return $output;
    }
}

// $classObject = new UrlDelivery();
// echo $classObject->getUrl('vishnu123Proofpng.png');

?>
