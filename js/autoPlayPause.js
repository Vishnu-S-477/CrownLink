let age = 55;

class AutoPlayPause{

   currentPlay = null;
   mainContainer = null;
   timer = 0;
    condition = false;
   
    activate(){
        this.getReference();
        this.muteUnmuteFunction();
        this.scrollFunction();
    }

    getReference(){
        let currentPage = null;
        if(contentManagement.IsAccountPlayActive){
           currentPage = contentManagement.AccountPlayCurrentPage;
        }
        else{
            currentPage = contentManagement.currentPage;
        }
         
        switch(currentPage){
            case 'home':{
                this.mainContainer = homePageMainContainer;
                break;
            }
            case 'post':{
                this.mainContainer = postPageMainContainer;
                break;
            }
            case 'reels':{
                this.mainContainer = reelPageMainContainer;
                break;
            }
            case 'accountPost':{
                this.mainContainer = accountPostMainContainer;
                break;
            }
            case 'accountReel':{
                this.mainContainer = accountReelMainContainer;
                break;
            }
        }
        
      
    }

    muteUnmuteFunction(){
        
         this.mainContainer.addEventListener('click',(e)=>{

            if(e.target.classList.contains('commentButtonStyle')){
                commentObject.showCommentContainer();
                commentObject.getCommentData(e);
                return;
            }
           
            if(e.target.classList.contains('likeButtonStyle')){
               
                likeUnlikeClassObject.likeTest(e.target);
                return;
            }
           
            if(e.target.classList.contains('saveButtonStyle')){
                saveClassObject.checkSave(e.target);
                return;
            }
            
            if(e.target.classList.contains('carousel-control-prev-icon')){
                return;
            }
           
            if(e.target.classList.contains('carousel-control-next-icon')){
                return;
            }
          
            if(e.target.id === 'postCollectionToggleButton'){
                return;
            }
        
         let subParentContainer = e.target.closest('.appendingParentContainer');
        
         let videoContainer = subParentContainer.querySelector('.videoStyle');
         let audioContainer = subParentContainer.querySelector('.audioClass');

         if(!(audioContainer) && !(videoContainer)){
            return;
         }
        
         let muteButton = subParentContainer.querySelector('.muteButtonStyle');
         let muteImage = muteButton.querySelector('.muteImageStyle');


         
         if(audioContainer){

            if(this.currentPlay == null){
               if(this.condition == false){
                this.condition = true;
                this.currentPlay = audioContainer;
                this.currentPlay.muted = false;
                this.currentPlay.play();
              muteImage.src="../LOGOS/unmutedAudio.png";
               }
               else{
                this.condition = false;
                this.currentPlay = audioContainer;
                this.currentPlay.muted = true;
                this.currentPlay.play();
                muteImage.src="../LOGOS/mutedAudio.png";
               }
               
            }
            else if(this.currentPlay == audioContainer){
                if(this.condition == false){
                    this.condition = true;
                    this.currentPlay.play();
                    this.currentPlay.muted = false;
                    muteImage.src="../LOGOS/unmutedAudio.png";
                }
                else{
                    this.condition = false;
                    this.currentPlay.muted = true;
                    muteImage.src="../LOGOS/mutedAudio.png";
                }
            }
            else if(this.currentPlay != audioContainer){
                if(this.condition == false){
                    this.condition = true;
                    this.currentPlay.pause();
                    this.currentPlay = audioContainer;
                    this.currentPlay.play();
                    this.currentPlay.muted = false;
                    muteImage.src="../LOGOS/unmutedAudio.png";
                }
                else{
                    this.condition = false;
                    this.currentPlay.pause();
                    this.currentPlay = audioContainer;
                    this.currentPlay.play();
                    this.currentPlay.muted = true;
                    this.muteImage.src="../LOGOS/mutedAudio.png";
                }
            }




            
         }
         if(videoContainer){
          
            if(this.currentPlay == null){
                this.currentPlay = videoContainer;
                this.currentPlay.play();
                if(this.condition == false){
                    this.condition = true;
                    this.currentPlay.muted = false;
                    muteImage.src="../LOGOS/unmutedAudio.png";
                }
                else{
                    this.condition = false;
                    this.currentPlay.muted = true;
                    muteImage.src="../LOGOS/mutedAudio.png";
                }
            }
            
            else{
              
                if(this.condition == false){
                    this.condition = true;
                    this.currentPlay.muted = false;
                    muteImage.src="../LOGOS/unmutedAudio.png";
                }
                else{
                    this.condition = false;
                    this.currentPlay.muted = true;
                    muteImage.src="../LOGOS/mutedAudio.png";
                }
            }
         }
        });
    }

    getHalfScreen(){
        let halfScreen = (window.innerHeight/2);
        return halfScreen;
    }

    getCloserElement(){
    
       let allContainer = this.mainContainer.querySelectorAll('.appendingParentContainer');
        let middeScreen = this.getHalfScreen();
       let closerElement = null;
       let smallerDistance = Infinity;

        allContainer.forEach((singleContainer)=>{
           
            let temp = singleContainer.getBoundingClientRect();
            let centerOfContainer = temp.top+(temp.height/2);
            let closeToMiddle = Math.abs(middeScreen-centerOfContainer);

            if(closeToMiddle < smallerDistance){
                closerElement = singleContainer;
                smallerDistance = closeToMiddle;
            }
        });
        return closerElement;
    }

    getVideoMusic(){
        if(this.condition == false){
            
            return true;
        }
        else{
            return false;
        }
    }

    dynamicSoundBar(mediumContainer){
        
       let parentContainer = mediumContainer.parentElement;
      
        let image =  parentContainer.querySelector('.muteImageStyle');
        if(this.condition == false){
            image.src='../LOGOS/mutedAudio.png';
        }
        else{
            image.src='../LOGOS/unmutedAudio.png';
        }
    }

    playAudio(){

     let closerContainer = this.getCloserElement();
     if(contentManagement.currentPage == 'home'){
       
        contentManagement.homeCurrentElement = closerContainer;
       
     }
     else if(contentManagement.currentPage == 'post'){
       
        contentManagement.postCurrentElement = closerContainer;
     }
     else if(contentManagement.currentPage == 'reels'){
       
        contentManagement.reelCurrentElement = closerContainer;
     }

    
      let  videoContainer = closerContainer?closerContainer.querySelector('.videoStyle'):null;
      let  audioContainer = closerContainer?closerContainer.querySelector('.audioClass'):null;
     
      if(closerContainer){
        if(!(videoContainer) && (!(audioContainer)) ){
           
            if(this.currentPlay == null){
                return;
            }


           if(closerContainer != this.currentPlay.parentElement){
            this.currentPlay.pause();
            this.currentPlay = null;
           }
        }
      }
     

    if(audioContainer){
        this.dynamicSoundBar(audioContainer);
    
        
        

        if(this.currentPlay == null){
          
            this.currentPlay = audioContainer;
            if(this.condition == false){
                this.currentPlay.muted = true;
            }
            else{
                this.currentPlay.muted = false;
            }
                
            this.currentPlay.play();
            this.dynamicSoundBar(audioContainer);
            
        }
        else if(closerContainer !== this.currentPlay.parentElement){
            
            this.currentPlay.pause();
            this.currentPlay = audioContainer;
            this.currentPlay.play();
            this.dynamicSoundBar(audioContainer);
            if(this.condition == true){
               this.currentPlay.muted = false;
            }
            else{
                this.currentPlay.muted = true;
            }

        }
       else if(closerContainer === this.currentPlay.parentElement){
        this.currentPlay.play();
        this.dynamicSoundBar(audioContainer);
        
        if(this.condition == true){
            this.currentPlay.muted = false;
        }
            
        }
    }


   
    if(videoContainer){
        
        if(this.currentPlay == null){
            this.currentPlay = videoContainer;
            this.currentPlay.play();
            this.currentPlay.muted = this.getVideoMusic();
            this.dynamicSoundBar(videoContainer);
        }
        else if(closerContainer !== this.currentPlay.parentElement){
           
            this.currentPlay.pause();
            this.currentPlay = videoContainer;
            videoContainer.play();
            this.currentPlay.muted = this.getVideoMusic();
            this.dynamicSoundBar(videoContainer);
        }
       else if(closerContainer === this.currentPlay.parentContainer){
        videoContainer.play();
        this.currentPlay.muted = this.getVideoMusic();
        this.dynamicSoundBar(videoContainer);
        }
    }
    
}

        scrollFunction(){
            window.addEventListener('scroll',()=>{
               clearTimeout(this.timer);
               this.timer =  setTimeout(()=>{
                    this.playAudio();
                },500);
            });
        }

}