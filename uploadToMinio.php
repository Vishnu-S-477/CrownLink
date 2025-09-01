<?php

class UploadToMinio {
    private $filePath = null;

    public function setPath($filePath) {
        $this->filePath = $filePath;
        return $this->upload();
    }

    private function upload() {
      
        if (!file_exists($this->filePath)){
            die("Error: File '$filePath' does not exist.\n");
        }

        $bucketName = "crownlink";   
        $minioAlias = "www";    
        $objectName = basename($this->filePath); 

        
        $destinationPath = "$minioAlias/$bucketName/$objectName"; 

     
        $minioCommand = '"D:\\DATA_BASE\\mc.exe" --config-dir "C:\\Users\\Vishnu S\\mc" cp "' . $this->filePath . '" "www/crownlink"';

        $output = [];
        $returnCode = 0;
        exec($minioCommand, $output, $returnCode);

        if ($returnCode === 0) {
            return true;
        } else {
            echo "Upload failed! Error output:\n";
            return false;
        }
    }
}


?>
