
<?php

class ServerToMinio{
    public $path = __DIR__.'/FinalUpload/';
    public $minioObject = null;
    public $userId = null;

    public function __construct($object,$userId){
        $this->minioObject = $object;
        $temp = str_replace(' ','',$userId);
        $temp2 = preg_replace('/[^A-Za-z0-9 ]/', '', $temp);
        $this->userId = $temp2;
        $this->uploadToMinio();
    }

    private function uploadToMinio(){
        foreach(glob($this->path.'/*') as $file){
            if(preg_match("/^$this->userId/",basename($file))){
                $this->minioObject->setPath($file);
               }
           
        }
    }
}

include 'uploadToMinio.php';


