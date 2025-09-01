const parentFileUploadContainer = document.querySelector('.parentFileUploadContainer');
const actualFileInputField = document.querySelector('.actualFileInputField');
let fileUploadObject = null;
let sqlUploadFileType = null;
//below code  for GET  Element to DOM for First Template
const closeButton1 = document.querySelector('.container1');
const firstTemplate = document.querySelector('.centerBox');
const reelsPostContainer = document.querySelector('.reelsPostContainer');
const reelsContainer = document.querySelector('.reelsContainer');
const redirectPostContainer = document.querySelector('.redirectPostContainer');
const uploadContainer = document.querySelector('.uploadContainerCover');
const uploadReelButton = document.querySelector('.reelUploadButton');
const reelFileName = document.querySelector('.reelFileName');
// below code for Get Element to DOM  for Second Template
const closeButton2 = document.querySelector('.container2');
const backWardButton = document.querySelector('.backIconStyle');
const secondTemplate = document.querySelector('.centerBox2');
const postMultiPostContainer = document.querySelector('.postMultiPostContainer');
const postContainer = document.querySelector('.postContainer');
const uploadContainer2 = document.querySelector('.uploadContainerCover2');
const multiPostContainer = document.querySelector('.multiPostContainer');

const postSelectedTitle = document.querySelector('.postSelectedAcknow');
const postFileName = document.querySelector('.postFileName');
const uploadPostButton = document.querySelector('.postUploadButton');
const bgmButton = document.querySelector('.addBGMButton');
const bgmNameStyle = document.querySelector('.BGMNameStyle');
// below code for Get File Reference 


let fileFormatClicked = null;

const jpgFileFormat = 'image/jpeg';

const pngFileFormat = 'image/png';

// below code for ADD EVENT TO REEL BUTTON 


reelsContainer.addEventListener('click',function(){
    fileFormatClicked = 'reel';
    actualFileInputField.click();
    
     reelsPostContainer.style.height = '212px';
     uploadContainer.style.display = 'block';
    
    });

    // below code for ADD EVENT TO REDIRECT POST BUTTON

    
    redirectPostContainer.addEventListener('click',function(){
        postTemplateAppear();
    });
    

// below code for ADD EVENT TO UPLOAD 1 BUTTON 

uploadReelButton.addEventListener('click',function(){
    reelsTemplateAppear();
    uploadContainer.style.display = 'none';
    reelsPostContainer.style.height = '300px';
  fileUploadObject.uploadToServer();
  contentManagement.isDownloading = true;
});


 


// below code for Remove The Upload Page

function removeUploadPage(){
    parentFileUploadContainer.style.top = '-1000px';
    parentFileUploadContainer.style.height = '0px';
    parentFileUploadContainer.style.width = '0px';
}

function appearUploadPage(){
    parentFileUploadContainer.style.top = '0px';
    parentFileUploadContainer.style.height = '100vh';
    parentFileUploadContainer.style.width = '100vw';
}

// below code for removeFirstTemplate and Appear Second Template

function postTemplateAppear(){
    firstTemplate.style.height = '0px';
    firstTemplate.style.width = '0%';
    firstTemplate.style.margin = '0px 0px -10000px 0px';
    secondTemplate.style.height = '280px';
    secondTemplate.style.width = '92%';
    secondTemplate.style.margin = '0px';
}

// below code for removeSecondTemplate and Appear First Template

function reelsTemplateAppear(){
    firstTemplate.style.height = '280px';
    firstTemplate.style.width = '92%';
    firstTemplate.style.margin = '0px 0px 0px 0px';
    secondTemplate.style.height = '0px';
    secondTemplate.style.width = '0%';
    secondTemplate.style.margin = '-1000px 0px 0px 0px';
}



// // below code for ADD EVENT TO UPLOAD BUTTON

uploadPostButton.addEventListener('click',function(){
   
    reelsTemplateAppear();
    uploadContainer2.style.display = 'none';
    postMultiPostContainer.style.height = '320px';
    fileUploadObject.uploadToServer();
    contentManagement.isDownloading = true;
   
});

// below code for ADD EVENT TO BACKWARD BUTTON

backWardButton.addEventListener('click',function(){
 reelsTemplateAppear();
});

// below code for ADD EVENT TO POST BUTTON

postContainer.addEventListener('click',function(){
    fileFormatClicked = 'post';
actualFileInputField.click();


 postMultiPostContainer.style.height = '260px';
 uploadContainer2.style.display = 'block';
 postSelectedTitle.innerHTML = "Post Name:";

});

// below code for ADD EVENT TO COLLECTION BUTTON
multiPostContainer.addEventListener('click',function(){
    fileFormatClicked = 'multiPost';
    actualFileInputField.click();
    postMultiPostContainer.style.height = '260px';
 uploadContainer2.style.display = 'block';
 postSelectedTitle.innerHTML = "Post Count :";
});

// below code for  ADD EVENT TO BGM BUTTON

bgmButton.addEventListener('click',function(){
fileFormatClicked = 'bgm';
actualFileInputField.click();

});






// below code for ADD EVENT TO CHANGE EVENT

actualFileInputField.addEventListener('change',function(){
    
    
  let fileReference = actualFileInputField.files;

 
  
  if(fileFormatClicked == 'reel'){
    
    if((fileReference.length != 1)){
        alert("Please Select Only One Reel For Upload");
        return;
    }
   else if(!(fileReference[0].type == 'video/mp4')){
      alert("Please Select MP4 Video File Format");
      return;
    }
    else{
        fileUploadObject.setFileReference(fileReference);
        reelFileName.innerHTML = fileReference[0].name;
        sqlUploadFileType = 'reel';
    }
  }
   
    else if(fileFormatClicked == 'post'){
        let fileType = fileReference[0].type;
        if(!(fileReference.length == 1)){
            alert("Please Select Only One Post");
           
            return;
        }
        else if(!(fileType == jpgFileFormat || fileType == pngFileFormat)){
            alert("Please Select JPG or PNG File Format");
            return;
        }
        else{
           
            postFileName.innerHTML = fileReference[0].name;
            fileUploadObject.setFileReference(fileReference);
            sqlUploadFileType = 'post';
        }
    }
    else if(fileFormatClicked == 'multiPost'){
        let temp = 0;
        let fileLength = fileReference.length;
        for(let i=0; i< fileLength; i++){
            if(!(fileReference[i].type == jpgFileFormat || fileReference[i].type == pngFileFormat)){
                temp++;
            }
        }
       if(temp != 0){
        alert("Please Select All Post As JPG or PNG File Format");
        return;
       }
        else{

            sqlUploadFileType = 'multiPost';
            postFileName.innerHTML = fileLength;
            fileUploadObject.setFileReference(fileReference);
        }
    }
    else if(fileFormatClicked == 'bgm'){
        if(!(fileReference.length == 1)){
            alert("Please Select Only One BGM");
            return;
        }
        else{
            let fileType = fileReference[0].type;
           if(!(fileType == 'audio/mpeg')){
            alert("Please Select MP3 Audio File Format");
           }
           else{

            bgmNameStyle.innerHTML = fileReference[0].name;
            fileUploadObject.setMusicFileReference(fileReference);
           }
        }

    }

    
});
    
  

    
// below code for FILE UPLOAD TO SERVER



class UploadServer{

    totalFilesSize = 0;
    currentFileSize = 0;

    file = null;

    musicFile = null;

    fileArray = [];

    musicFileArray = [];

    fileFormatClicked = null;

    setFileReference(fileReference){
  this.file = fileReference;
    }

    setMusicFileReference(musicFileReference){
        this.musicFile = musicFileReference;
    }

   async uploadToServer(){
    const dynamicBar = document.querySelector('.dynamicBar');
    const progressStatus = document.querySelector('.progressStatus');
    dynamicBar.innerHTML = '0.00';
    progressStatus.innerHTML = 'P R O C E S S I N G';
   
        if(this.file == null){
            alert("Please Select The File Before Upload");
            return;
        }
        uploadBarVisible();
        for(let i=0; i<this.file.length; i++){
            this.totalFilesSize += this.file[i].size;
        }
        if(this.musicFile != null){
            this.totalFilesSize += this.musicFile[0].size;
        }

        progressBar(0,this.totalFilesSize);

       
        this.fileFormatClicked = fileFormatClicked;
        parentFileUploadContainer.style.top = '-1000px';
        parentFileUploadContainer.style.height = '0px';
        parentFileUploadContainer.style.width = '0px';

        let totalFiles = this.file.length;
        this.destroy();
        this.fileArray.length = 0;
        this.musicFileArray.length = 0;
        for(let i=0; i<totalFiles; i++){
           

          await this.sliceToUpload(this.file[i],i);
           let tempObject = {[i]:this.file[i].name,'type':this.file[i].type};
           this.fileArray.push(tempObject);
        }

        if(!(this.musicFile == null)){
            this.file = this.musicFile;
          await  this.sliceToUpload(this.file[0],0);
            let tempObject = {'BGMName':this.file[0].name,'type':this.file[0].type};
            this.musicFileArray.push(tempObject);
        }

             this.sqlfetchApi();
           
         

        
    }

   async sliceToUpload(currentFile,fileNumbers){
    const fileNumber = fileNumbers;
        const fileSize = currentFile.size;
       
        const chunkSize = (1024*1024)*2;
        const totalChunk = Math.ceil(fileSize/chunkSize);
        let uploadedChunk = 0;
        for(let i = 1; i<= totalChunk ; i++){
            let endChunk = Math.min(uploadedChunk+chunkSize,fileSize);
           
            let data = currentFile.slice(uploadedChunk,endChunk);
           
            uploadedChunk += chunkSize;

            if(i == totalChunk){
                this.currentFileSize += fileSize - ((i-1)*chunkSize);
            }
            else{
                this.currentFileSize += chunkSize;
            }
            
            
           await this.fetchApi(data,totalChunk,i,fileNumber);
        }
    }

   async fetchApi(fileData,totalChunk,currentChunk,fileNumber){
    
        let formDataReference = new FormData();
        formDataReference.append('totalChunk',totalChunk);
        formDataReference.append('chunkNumber',currentChunk);
        formDataReference.append('data',fileData);
        formDataReference.append('type',this.file[fileNumber].type);
        formDataReference.append('name',this.file[fileNumber].name);
        formDataReference.append('userId',userClass.getUserId());
       


   let rawResult =  await  fetch('../uploadReceiver.php',{
            method:'POST',
            body:formDataReference
        });
    let result = await rawResult.text();
    
    
        if(result.trim() == 'Success'){
            progressBar(this.currentFileSize,this.totalFilesSize);
        }
        else{
          
        }
   
    }

   async sqlfetchApi(){
       
        if(this.musicFileArray.length == 0){
            this.musicFileArray.push({'BGMName':null,'type':null});
        }
      
      
      await  fetch('../uploadReceiver.php',{
            method:'POST',
            headers:{'Content-Type':'application/json'},
            body:JSON.stringify({'fileArray':this.fileArray,'musicArray':this.musicFileArray,'uploadType':sqlUploadFileType,'userId':userClass.getUserId()})
        });
    }

   async destroy(){
      let formReference = new FormData();
       formReference.append('destroy','Destroy');
       formReference.append('userId',userClass.getUserId());
     //  formReference.append('userId',userClass.getUserId());
      let serverResponse  =   await fetch('../RemoveServerData.php',{
         method:'POST',
         body:formReference
        });

        let result =await serverResponse.text();
     
    }


}

   fileUploadObject = new UploadServer();

// below code for add Close Button

closeButton1.addEventListener('click',function(){
   
    removeUploadPage();
    reelsTemplateAppear();
});

closeButton2.addEventListener('click',function(){
   
    removeUploadPage();
    reelsTemplateAppear();
});





