let designCardContainer = document.querySelector('.designCard');
let designCardContent = document.querySelector('.designCardContent');
let designCardImage = document.querySelector('.designCardImage');
let uploadIcon = document.querySelector('.uploadButtonStyle');
let logoutButton = document.querySelector('.logoutButton');
class DesignCard{
    timer = 0;

    constructor(){
        uploadIcon.addEventListener('click',()=>{
            if(contentManagement.isDownloading){
                uploadBarVisible();
            }
            else{
                this.displayNoUploads();
            }
           
        });
        logoutButton.addEventListener('click',()=>{
            logoutObject.logout();
        });
    }

    displayUploadsExist(){
        designCardImage.src = 'LOGOS/wrongIcon.png';
        designCardContent.innerHTML = 'Wait Uploading';
        designCardContainer.style.margin = '0px';
        this.acivateTimer();
    }

    displayUploadsComplete(){
        designCardImage.src = 'LOGOS/rightIcon.png';
        designCardContent.innerHTML = 'Upload Completed';
        designCardContainer.style.margin = '0px';
        this.acivateTimer();
    }

    displayNoUploads(){
        designCardImage.src = 'LOGOS/wrongIcon.png';
        designCardContent.innerHTML = 'No Upload Found';
        designCardContainer.style.margin = '0px';
        this.acivateTimer();
    }

    serverBusy(){
        designCardImage.src = 'LOGOS/wrongIcon.png';
        designCardContent.innerHTML = 'Server Busy';
        designCardContainer.style.margin = '0px';
        this.acivateTimer();
    }


    acivateTimer(){
        clearTimeout(this.timer);
      this.timer =   setTimeout(()=>{
        designCardContainer.style.margin = '-5000px 0px 0px 0px';
        },3000);
    }
}