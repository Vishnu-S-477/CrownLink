let uploadFlag = 'false';
let parent = document.querySelector('.ProgressBarDetailContainer');
    let minimizeButton = document.querySelector('.minimizeStyle');

    minimizeButton.addEventListener('click',function(){
     
        uploadBarHide();
    });
    
   function uploadBarVisible(){
    parent.style.top = '15vh';
   }

   function uploadBarHide(){
    parent.style.top = '-500vh';
   }

    function progressBar(currentChunk,TotalChunk){
        const dynamicBar = document.querySelector('.dynamicBar');
        const progress = document.querySelector('.progressColor');
        const progressStatus = document.querySelector('.progressStatus');
        const percentage = (currentChunk/TotalChunk)*100;
        const modofiedPercentage = percentage.toFixed(2);
        dynamicBar.innerHTML = modofiedPercentage;
        progress.style.width = `${modofiedPercentage}%`;
        progressStatus.innerHTML = 'U P L O A D I N G';
       
        if(modofiedPercentage == 100.00){
            progressStatus.innerHTML = 'C O M P L E T E D';
            designCardObject.displayUploadsComplete();
            contentManagement.isDownloading = false;
            setTimeout(function(){
                uploadBarHide();
                dynamicBar.innerHTML = '0.00';
                progressStatus.innerHTML = 'P R O C E S S I N G';
            },2000);
           
        }

        
        
    }

   