class AccountReelPostPlay{
  initialViewElement = null;
  nativeContentType = null;
  initiallySelectedItemCount = 0;
  startingTemplate = 0; 
  endingTemplate = 0; 
  requestCount = 0;  

  prevLazyLoadPosition = null;   
  nextLazyLoadPosition = null;   


  nextLoadCount = 0;

  serverData = null;





  startTotalTemplate = 0;
  totalTemplate = 0;
  startPostCount = 0;
  startPostCollectionCount = 0;
  startReelsCount = 0;
  
  endPostCount = 0;
  endPostCollectionCount = 0;
  endReelsCount = 0;
  

  prevLazyLoadCondition = false;
  nextLazyLoadCondition = false;

  prevLazyLoadReference= null;
  nextLazyLoadReference = null;

  operation = null;
  pageType = null;
  itemId = null;
  itemPosition = null;

   playReelPost(element){
    accountObject.clearAccountPage();
    contentManagement.showHeader();
    this.operation = element.dataset.operation;
    this.pageType = element.dataset.contentType;
    this.itemId = element.dataset.contentId;
    this.itemPosition = element.dataset.count;
    this.nativeContentType = element.dataset.nativeContent;

    this.initiallySelectedItemCount = parseInt(this.itemPosition);
    this.setStartingTemplate();
}

calculateInitialShow(){
   
    if(this.nativeContentType == 'post'){
        
       
        this.initialViewElement = accountPostMainContainer.querySelector(`.post-${this.itemPosition}`);
       
    }
    else if(this.nativeContentType == 'postCollection'){
        this.initialViewElement = accountPostMainContainer.querySelector(`.postCollection-${this.itemPosition}`);
        
    }
    else{
        this.initialViewElement = accountReelMainContainer.querySelector(`.reels-${this.itemPosition}`);
        
    }
}

    setStartingTemplate(){
        if(this.initiallySelectedItemCount -1 == 0){
            this.startingTemplate = this.initiallySelectedItemCount;
           
        }
        else{
            this.startingTemplate = this.initiallySelectedItemCount-1;
           
        }
     
       

        if(this.pageType == 'post'){
            this.startPostCount  = this.startingTemplate;
            this.startPostCollectionCount = this.startingTemplate;
            this.startTotalTemplate = (this.startingTemplate*2)-1;
        }
        else{
            this.startReelsCount = this.startingTemplate;
            this.startTotalTemplate = this.startingTemplate;
        }
        
        
        
            if(this.pageType == 'post'){
               
                contentManagement.swapContents('accountPost');
            }
            else{
               
                contentManagement.swapContents('accountReels');
            }
        
        
        
        
        this.getData();
       
    }


   

   async getData(){
        let formData = new FormData();
        formData.append('initialTotalCount',this.startTotalTemplate); // used for OFFSET
        formData.append('totalTemplateCount',(this.pageType == 'post')?3:6);  // request Count 
        formData.append('userId',userClass.getUserId());
        formData.append('pageType',this.pageType);
        formData.append('operation',this.operation);
        formData.append('initialPostCount',this.startPostCount);
        formData.append('initialPostCollectionCount',this.startPostCollectionCount);
        formData.append('initialReelsCount',this.startReelsCount); 
        let serverResponse =   await fetch('../BackendContentGeneration/contentGenerate.php',{
            method:'POST',
            body:formData
        });

        let standardResult = await serverResponse.json();
        this.serverData = standardResult;
        this.addDataToMaintainNext();
        this.calculateFirstPreviousWatchPoints();
    }

    calculateFirstPreviousWatchPoints(){
        if(this.startingTemplate == 1){
            return;
        }
           
            if(this.serverData.totalDeliveryBox <= 3){
                this.prevLazyLoadPosition = (this.pageType == 'post')?accountPostMainContainer.querySelector(`.main-count-${(this.startingTemplate*2)-1}`):accountReelMainContainer.querySelector(`.main-count-${this.startingTemplate}`);
            }
            else{
                this.prevLazyLoadPosition = (this.pageType == 'post')?accountPostMainContainer.querySelector(`.main-count-${this.startingTemplate*2}`):accountReelMainContainer.querySelector(`.main-count-${this.startingTemplate+1}`);
            }
        this.lazyLoadingPreviousTemplate();
    }


    addDataToMaintainPrev(){

        if(this.serverData.totalDeliveryBox == 0){
            return;
        }
            if(this.pageType == 'post'){
                accountPostMainContainer.insertAdjacentHTML("afterbegin",this.serverData.deliveryContent);
               
            }
            else{
                accountReelMainContainer.insertAdjacentHTML("afterbegin",this.serverData.deliveryContent);
                
            }
            
            this.calculateprevWatchPoints();
    }   

   
   
    addDataToMaintainNext(){
        if(this.serverData.totalDeliveryBox == 0){
            return;
        }
      
        this.endingTemplate += (this.pageType == 'post')?((this.endingTemplate == 0)?((this.startTotalTemplate -1)+this.serverData.totalDeliveryBox):this.serverData.totalDeliveryBox):(this.endingTemplate == 0)?(((this.startTotalTemplate-1))+this.serverData.totalDeliveryBox):this.serverData.totalDeliveryBox;
       
      
            if(this.pageType == 'post'){
             this.endPostCount += (this.endPostCount == 0)?((this.startPostCount-1)+this.serverData.totalPost):this.serverData.totalPost;
             this.endPostCollectionCount += (this.endPostCollectionCount == 0)?((this.startPostCollectionCount-1)+this.serverData.totalPostCollection):this.serverData.totalPostCollection;
            
             accountPostMainContainer.insertAdjacentHTML("beforeend",this.serverData.deliveryContent);
            }
            else{
                this.endReelsCount +=(this.endReelsCount == 0)?((this.startReelsCount-1)+this.serverData.totalReels):this.serverData.totalReels;
               
                accountReelMainContainer.insertAdjacentHTML("beforeend",this.serverData.deliveryContent);
            }
         
            if(contentManagement.IsAccountPlayActive == false){
                this. oneTimeExecuteFunction();
            }

        this.calculateNextWatchPoints();
    }

    oneTimeExecuteFunction(){
        this.calculateInitialShow();
         this.initialViewElement.scrollIntoView({ behavior: "auto", block: "center" });
         contentManagement.IsAccountPlayActive = true;
         
         if(this.pageType == 'post'){
            contentManagement.AccountPlayCurrentPage = 'accountPost';
            if(!(contentManagement.IsAccountPostEventAdd)){
                contentManagement.IsAccountPostEventAdd = true;
                objectMute.activate();
            }
         }
         else{
            contentManagement.AccountPlayCurrentPage = 'accountReel';
            if(!(contentManagement.IsAccountReelsEventAdd)){
                contentManagement.IsAccountReelsEventAdd = true;
                objectMute.activate();
            }
         }
     }


 



    calculateNextWatchPoints(){
      
        if(this.serverData.totalDeliveryBox >= 4){
            this.nextLazyLoadPosition = (this.pageType == 'post')?accountPostMainContainer.querySelector(`.main-count-${this.endingTemplate-1}`):accountReelMainContainer.querySelector(`.main-count-${this.endingTemplate-1}`);
           
            this.lazyLoadingNextTemplate();
        }
        else if(this.serverData.totalDeliveryBox == 3){
            this.nextLazyLoadPosition =(this.pageType == 'post')?accountPostMainContainer.querySelector(`.main-count-${this.endingTemplate}`):accountReelMainContainer.querySelector(`.main-count-${this.endingTemplate}`);
           
            this.lazyLoadingNextTemplate();          
        }
    }

    

    calculateprevWatchPoints(){
        if(this.startingTemplate == 1){
            return;
        }
        if(this.serverData.totalDeliveryBox >= 4){
            this.prevLazyLoadPosition = (this.pageType == 'post')?accountPostMainContainer.querySelector(`.main-count-${(this.startingTemplate*2)}`):accountReelMainContainer.querySelector(`main-count-${(this.startingTemplate+1)}`);
            this.lazyLoadingPreviousTemplate();
           
          }
          else if(this.serverData.totalDeliveryBox <= 3){
              this.prevLazyLoadPosition = (this.pageType == 'post')?accountPostMainContainer.querySelector(`.main-count-${(this.startingTemplate*2)-1}`):accountReelMainContainer.querySelector(`main-count-${this.startingTemplate}`);
              this.lazyLoadingPreviousTemplate();
          }
      }


    lazyLoadingPreviousTemplate(){
        this.prevLazyLoadCondition = true;
        this.prevLazyLoadReference = new IntersectionObserver((entries)=>{
          entries.forEach((entry)=>{
              if(entry.isIntersecting){
                this.prevStopObserver();
                this.getPrevData();
              }
          });
        },{
          root:null,
          rootMargin:'0px',
          threshold:0.1
        });
        this.prevLazyLoadReference.observe(this.prevLazyLoadPosition);
      }

     nextStopObserver(){
        if(this.nextLazyLoadCondition){
           this.nextLazyLoadReference.disconnect();
           this.nextLazyLoadCondition = false;
        }
        
     }

     prevStopObserver(){
        if(this.prevLazyLoadCondition){
            this.prevLazyLoadCondition = false;
           this.prevLazyLoadReference.disconnect();
        }
        
     }
  
      lazyLoadingNextTemplate(){
       
        this.nextLazyLoadCondition = true;
          this.nextLazyLoadReference = new IntersectionObserver((entries)=>{
              entries.forEach((entry)=>{
                  if(entry.isIntersecting){
                    this.nextStopObserver();
                    this.getNextData();
                  }
              });
            },{
              root:null,
              rootMargin:'0px',
              threshold:0.1
            });
            this.nextLazyLoadReference.observe(this.nextLazyLoadPosition);
      }

      async getNextData(){
        let formData  = new FormData();
        formData.append('initialPostCount',this.endPostCount+1);
        formData.append('initialPostCollectionCount',this.endPostCollectionCount+1);
        formData.append('totalTemplateCount',(this.pageType == 'post')?3:6);  
        formData.append('initialReelsCount',this.endReelsCount+1);
        formData.append('initialTotalCount',this.endingTemplate+1);
        formData.append('userId',userClass.getUserId());
        formData.append('pageType',this.pageType);
        formData.append('operation',this.operation);

        let serverResponse =   await fetch('../BackendContentGeneration/contentGenerate.php',{
            method:'POST',
            body:formData
        });

        this.serverData = await serverResponse.json();
        this.addDataToMaintainNext();
      }


      async getPrevData(){
        let formData  = new FormData();
       
        if(this.pageType == 'post'){
        
            if(this.startingTemplate >= 5){
                formData.append('initialTotalCount',((this.startingTemplate-3)*2)-1);
                formData.append('initialPostCount',this.startingTemplate-3);
                formData.append('initialPostCollectionCount',this.startingTemplate-3);
                formData.append('initialReelsCount',4000);
                formData.append('totalTemplateCount',3); // request Count
                this.startingTemplate -= 3;

            }
            else{
                formData.append('initialTotalCount',1);
                formData.append('initialPostCount',1);
                formData.append('initialPostCollectionCount',1);
                formData.append('initialReelsCount',4000);
                formData.append('totalTemplateCount',this.startingTemplate-1);  // request Count 
                this.startingTemplate =1;
            }
        }
        else{
            if(this.startingTemplate >= 8){
                formData.append('initialTotalCount',this.startingTemplate-6);
                formData.append('initialPostCount',4000);
                formData.append('initialPostCollectionCount',4000);
                formData.append('initialReelsCount',this.startingTemplate-6);
                formData.append('totalTemplateCount',6); // request Count
                this.startingTemplate -= 6;

            }
            else{
                formData.append('initialTotalCount',1);
                formData.append('initialPostCount',4000);
                formData.append('initialPostCollectionCount',4000);
                formData.append('initialReelsCount',1);
                formData.append('totalTemplateCount',this.startingTemplate-1); // request Count
                this.startingTemplate =1;
            }
        }
       
        formData.append('userId',userClass.getUserId());
        formData.append('pageType',this.pageType);
        formData.append('operation',this.operation);

        let serverResponse =   await fetch('../BackendContentGeneration/contentGenerate.php',{
            method:'POST',
            body:formData
        });

        this.serverData = await serverResponse.json();
        this.addDataToMaintainPrev();
      }


}
















if(lazyLoad2Object.smallBoxCurrentType == 'myPost'){
    if(lazyLoad2Object.smallBoxCurrentItem == 'post'){
      this.ownPostEndCount = itemPosition;
    }
    else if(lazyLoad2Object.smallBoxCurrentItem == 'reels'){
        this.ownReelEndCount = itemPosition;
    }
}
else if(lazyLoad2Object.smallBoxCurrentType == 'saved'){
    if(lazyLoad2Object.smallBoxCurrentItem == 'post'){

    }
    else if(lazyLoad2Object.smallBoxCurrentItem == 'reels'){

    }
}