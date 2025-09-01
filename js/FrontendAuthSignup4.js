  
  
  
  class GenderSelection{
    gender = 'null';
    boyIcon = document.querySelector('.boyIconStyle');
    girlIcon = document.querySelector('.girlIconStyle');
    boyAcknow = document.querySelector('.boyIconNotify');
    girlAcknow = document.querySelector('.girlIconNotify');

    constructor(){
        this.addEventFunction();
    }

    addEventFunction(){
        this.boyIcon.addEventListener('click',()=>{
            this.gender = 'boy';
            this.boySelectFunction();
        });

        this.girlIcon.addEventListener('click',()=>{
            this.gender = 'girl';
            this.girlsSelectFunction();
        });
    }

    serverReturnGender(serverData){
        this.gender = serverData;
            if(this.gender == 'boy'){
                this.boySelectFunction();
            }
            else if(this.gender == 'girl'){
                this.girlsSelectFunction();
            }
        
        
    }

    boySelectFunction(){
            this.girlIcon.classList.remove('addBorder');
            this.boyIcon.classList.add('addBorder');
            this.girlAcknow.classList.remove('showAcknow');
            this.girlAcknow.classList.add('hideAcknow');
            this.boyAcknow.classList.remove('hideAcknow');
            this.boyAcknow.classList.add('showAcknow');
    }

    girlsSelectFunction(){
            this.boyIcon.classList.remove('addBorder');
            this.girlIcon.classList.add('addBorder');
            this.girlAcknow.classList.remove('hideAcknow');
            this.girlAcknow.classList.add('showAcknow');
            this.boyAcknow.classList.remove('showAcknow');
            this.boyAcknow.classList.add('hideAcknow');        
    }
  }
  

  
  class ProfilePhoto{


    actualProfileData = null;

    base64Data = null;

    galleryVariable = document.querySelector('.galleryPhotoStyle');
    webCamera = document.getElementById('webCameraOn');
    captureButton = document.getElementById('captureId');

    stream = null;
    videoStreamContainer = document.querySelector('.videoStreamContainer');
    video = document.querySelector('.videoStream');
    videoCloseButton = document.querySelector('.videoStreamCloseButton');

    canvas = document.getElementById('canvas');
    context = this.canvas.getContext('2d');

    webImageViewContainer = document.querySelector('.webImageViewContainer');
    imageView = document.querySelector('.webCameraCapturedImage');
    webImageViewCloseButton = document.querySelector('.webViewCloseButton');
    
    hiddenInputField = document.getElementById('hiddenInputField');

     previousPage = document.querySelector('.prevButton');
     createAccount = document.querySelector('.nextButton');

    constructor(){
        this.addEventFunction();
    }
    
    addEventFunction(){
        this.galleryVariable.addEventListener('click',()=>{
            this.hiddenInputField.click();
            if(this.stream){
                this.cameraOff();
                this.videoStreamContainer.style.display = 'none';
            }
        });
        this.hiddenInputField.addEventListener('change',()=>{
            let selectedImage = hiddenInputField.files[0];
            this.readFileDisplayProfile(selectedImage);
           this.actualProfileData = selectedImage;
        });
    

        this.webCamera.addEventListener('click',()=>{
            this.webCameraActivate();
        });

        this.captureButton.addEventListener('click',()=>{
            this.captureImage();
        });

        this.webImageViewCloseButton.addEventListener('click',()=>{
            this.imageView.src = '';
            this.webImageViewContainer.style.display = 'none';
    
        });

        this.videoCloseButton.addEventListener('click',()=>{
            this.cameraOff();
            this.videoStreamContainer.style.display = 'none';
            this.captureButton.disabled = true;
        });


        this.previousPage.addEventListener('click',()=>{
            window.location.href="../FrontendAuthentication/Signup3.php";
        });


        this.createAccount.addEventListener('click',()=>{
        
            this.preuploadDataCheck();
        });

       

       
    }

   readFileDisplayProfile(imageObject){
    
            let fileReadObject1 = new FileReader();
            fileReadObject1.readAsDataURL(imageObject);
    
            fileReadObject1.onload = ((event)=>{
                
                this.imageView.src = event.target.result;
                
                this.webImageViewContainer.style.display = 'block';
               
                this.hiddenInputField.value = '';

                this.base64Data = this.imageView.src;

            });
   }

                    serverProfileDisplay(image){
                        if(image){
                        this.imageView.src = image;
                        this.webImageViewContainer.style.display = 'block';
                        }
                    }

            async webCameraActivate(){
                this.stream =  await navigator.mediaDevices.getUserMedia({video:true})
                if(this.stream){
                    this.webImageViewContainer.style.display = 'none';
                    this.videoStreamContainer.style.display = 'block';
                    this.video.srcObject = this.stream;
                    this.canvas.style.display = 'block';
                    this.captureButton.disabled = false;
                }
                else{
                    alert("Camera Access Denied");
                }
          }
    
                captureImage(){
                        if(this.canvas){
                            this.context.drawImage(this.video,0,0,this.canvas.width,this.canvas.height);
                        }
                        let source = this.canvas.toDataURL('image/png');
                        this.videoStreamContainer.style.display = 'none';
                        this.webImageViewContainer.style.display = 'block';
                        this.imageView.src = source;
                    
                        this.canvas.style.display='none';
                        this.canvas.remove();
                        this.cameraOff();
                        this.captureButton.disabled = true;

                        this.base64Data = this.imageView.src;
                      this.actualProfileData =   this.convertUrlDataToFile(source);
                }


                    convertUrlDataToFile(dataURL){

                        let array = dataURL.split(',');

                        let mimeType = array[0].match(/:(.*?);/);

                        

                        let filetype = mimeType[1];

                        let base64Data = array[1];

                        let decodedData = atob(base64Data);

                        let binaryDataArray = new Uint8Array(decodedData.length);

                        for(let i=0;i<decodedData.length;i++){
                            binaryDataArray[i] = decodedData.charCodeAt(i);
                        }

                        let blobData = new Blob([binaryDataArray],{type:filetype});

                        return new File([blobData],'webProfilePicture',{type:filetype});

                    }


                    cameraOff(){
                            let allTracks = this.stream.getTracks();
                            for(let i = 0; i<allTracks.length; i++){
                                allTracks[i].stop();
                            }
                        }

                        preuploadDataCheck(){
                            let gender = genderClassobject.gender;
                            if(gender == 'boy' || gender == 'girl'){
                               
                                this.sessionStorage();
                            }
                            else{
                                alert("Please Select Your Gender");
                            }
                        }


                        sessionStorage(){
                            this.createAccount.disabled = true;
                            let formObject = new FormData();
                            if(this.actualProfileData){
                            formObject.append('profileName',this.actualProfileData.name||'');
                            }
                            formObject.append('profileImage',this.actualProfileData||'');
                            formObject.append('base64Url',this.base64Data||'');
                            formObject.append('gender',genderClassobject.gender);
                            formObject.append('type',this.actualProfileData?this.actualProfileData.type:'');
                            
                            this.uploadToServer(formObject);

                        }

                       async uploadToServer(formObject){
                        
                          let serverResponse =  await fetch('../BackendPreSignup/SessionSignup4.php',{
                            method:'POST',
                            body:formObject
                           });

                           let serverResult = await serverResponse.json();

                           this.decisionMaking(serverResult);
                          

                        }

                        decisionMaking(serverResponse){
                            if(serverResponse['status'] == '400'){
                                alert("Missing Input Fields");
                            }
                            else if(serverResponse['status'] == '200'){
                              window.location.href="../BackendAuthentication/PreSignup.php";
                            }
                        }




}


let genderClassobject = new GenderSelection();


let profileClassObject = new ProfilePhoto();
  
  
  
 






   

    

    

   

    


    

    




    

   

    


















