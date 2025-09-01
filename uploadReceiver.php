<?php




ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);






class FileReceiverUploader{

    public $chunkNumber = null;
     
    public $totalChunk = null;

    public $data = null;

    public $type = null;

    public $name = null;

    public $tempDir = __DIR__ . '/TEMP/'; 

    public $userId = null;

    public function __construct($chunkNumber,$totalChunk,$data,$name,$type,$userId){
        $this->chunkNumber = $chunkNumber;
        $this->totalChunk = $totalChunk;
        $this->data = $data;
        $this->type = $type;
        $partialName = preg_replace('/[^A-Za-z0-9 ]/', '',$userId.$name);
        $partName = str_replace(' ','',$partialName);
        $this->name = $partName.'.'.(basename($this->type));
        $this->userId = $userId;
        $this->storeToTemp();
    }

    public function storeToTemp(){

         $path = $this->tempDir.$this->name.'part'.$this->chunkNumber;
        if (!move_uploaded_file($this->data['tmp_name'], $path)) {
            die("Failed");
        }
        
        echo("Success");
        if($this->chunkNumber == $this->totalChunk){
          $this->chunkToRealData();
        }
    }

    public function chunkToRealData(){

        $finalPath = __DIR__.'/FinalUpload/';
        $finalFile = fopen($finalPath.$this->name,'wb');
        for($i=1;$i<=$this->totalChunk;$i++){
         $chunkFile = fopen($this->tempDir.$this->name.'part'.$i,'rb');
    
         while(!feof($chunkFile)){
            $readedFile = fread($chunkFile,8192);
            fwrite($finalFile,$readedFile);
         }
         fclose($chunkFile);
        }
        fclose($finalFile);
       // echo("Created_Original_File");
    }

   
}









 $classObject = null;

$type = !empty($_POST['type'])?'in':null;

if(!($type == null)){
  $classObject =   new FileReceiverUploader($_POST['chunkNumber'],$_POST['totalChunk'],$_FILES['data'],$_POST['name'],$_POST['type'],$_POST['userId']);
}



class storeToDatabase{

    public $userId = null;
    
    public $fileArray = null;

    public $bgmArray = null;

    public $uploadedType = null;

    public $databaseObject = null;


    public function __construct($fileArray,$bgmArray,$uploadedType,$userId,$databaseObject){
        $this->fileArray = $fileArray;
        $this->bgmArray = $bgmArray;
        $this->uploadedType = $uploadedType;
        $this->databaseObject = $databaseObject;
        $this->userId = $userId;
        $this->decisionMaker();
    }

    private function decisionMaker(){
        if($this->uploadedType == 'reel'){
            $this->reelData();
        }

        else if($this->uploadedType == 'post'){
           $this->postData();
        }
        else{
           $this->postCollectionData();
        }
    }

    private function reelData(){
      $userId = $this->userId;
      $tempReelId = $userId.$this->fileArray[0][0];
      $type = $this->fileArray[0]['type'];
      $partialReelId = preg_replace('/[^A-Za-z0-9 ]/', '', $tempReelId);
      $partreelId = str_replace(' ','',$partialReelId);
      $reelId = $partreelId.'.'.basename($type);
      $time = (string)time();
        $sqlStmt = $this->databaseObject->prepare("INSERT INTO CrownLink_Reels VALUES(?,?,?)");
        $sqlStmt->bind_param("sss",$userId,$reelId,$time);
        $sqlStmt->execute();
    }

    private function postData(){
            $time = (string)time();
            $bgmId = $this->bgmArray[0]['BGMName'];
            $bgmtype = $this->bgmArray[0]['type'];
            $userId = $this->userId;
            $partialPostId = preg_replace('/[^A-Za-z0-9 ]/', '',$userId.$this->fileArray[0][0]);
            $partPostId = str_replace(' ','',$partialPostId);
            $postId = $partPostId.'.'.basename($this->fileArray[0]['type']);
        if($bgmId != null){
          
          $partialBgmIds = preg_replace('/[^A-Za-z0-9 ]/', '',$userId.$bgmId);
          $partBgmId = str_replace(' ','',$partialBgmIds);
          $bgmIds = $partBgmId.'.'.basename($bgmtype);
           $sqlStmt = $this->databaseObject->prepare("INSERT INTO CrownLink_Post  VALUES(?,?,?,?)");
          
           $sqlStmt->bind_param("ssss",$bgmIds,$userId,$postId,$time);
           $sqlStmt->execute();

           }
           else{
            $sqlStmt = $this->databaseObject->prepare("INSERT INTO CrownLink_Post (userId,postId,postTime) VALUES(?,?,?)");
            $sqlStmt->bind_param("sss",$userId,$postId,$time);
            $sqlStmt->execute();
           }
    }

    private function postCollectionData(){
        $collectionId = bin2hex(random_bytes(7));
        $time = (string)time();
        $userId = $this->userId;
        $bgmId = $this->bgmArray[0]['BGMName'];
        $bgmType = $this->bgmArray[0]['type'];
        $partialBgmIds = !empty($bgmId)?preg_replace('/[^A-Za-z0-9 ]/', '',$userId.$bgmId):null;
        $partBgmId = !empty($bgmId)?str_replace(' ','',$partialBgmIds):null; 
        $bgmIds = !empty($bgmId)?$partBgmId.'.'.basename($bgmType):null;
        for($i=0;$i<count($this->fileArray);$i++){
          
           // $postId = str_replace(' ','',$userId.$this->fileArray[$i][$i]);
           $partialPostId = preg_replace('/[^A-Za-z0-9 ]/', '',$userId.$this->fileArray[$i][$i]);
           $partPostId = str_replace(' ','',$partialPostId);
           $postId = $partPostId.'.'.basename($this->fileArray[$i]['type']);
            if($bgmId != null){
               
            
                    $sqlStmt = $this->databaseObject->prepare("INSERT INTO CrownLink_Post_Collection  VALUES(?,?,?,?,?)");
                   $sqlStmt->bind_param("sssss",$postId,$collectionId,$userId,$time,$bgmIds);
                  if($sqlStmt->execute()){
                    echo("Success");
                  }
                  else{
                    echo("Failed");
                  }
                
            }
            else{
               
                    $sqlStmt = $this->databaseObject->prepare("INSERT INTO CrownLink_Post_Collection (postCollectionId,postId,userId,postTime) VALUES(?,?,?,?)");
                    $sqlStmt->bind_param("ssss",$collectionId,$postId,$userId,$time);
                    if($sqlStmt->execute()){
                        echo("Success");
                      }
                      else{
                        echo("Failed");
                      }
                
            }
        }
        
    }

    public function __destruct(){
      new Destroyer($this->userId);
    }

    
}


$sqlRawData = !empty(file_get_contents('php://input'))?file_get_contents('php://input'):null;
include 'database.php';
include 'ServerToMinio.php';
include 'RemoveServerData.php';
$dbObject = DatabaseConnection::connection();



if($sqlRawData){
  $standardArray = json_decode($sqlRawData,true);
  $classObject = new ServerToMinio(new uploadToMinio(),$standardArray['userId']);
    $storeDataClass = new storeToDatabase($standardArray['fileArray'],$standardArray['musicArray'],$standardArray['uploadType'],$standardArray['userId'],$dbObject);
}




