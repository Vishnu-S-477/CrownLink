<?php

class RemoveMinioData{
  



   public function removeData($fileName){

    $command = '"D:\\DATA_BASE\\mc.exe" --config-dir "C:\\Users\\Vishnu S\\mc" rm "www/crownlink/' . $fileName . '"';

    

    $output = [];
    $returnCode = 0;
    exec($command,$output,$returnCode);

    if($returnCode == 0){
        return true;
    }
    else{
        return false;
    }
   }
}


