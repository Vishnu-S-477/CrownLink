class GetContent{
    initialTotalCount = 0;
    totalTemplateLimit = 0;
    initialReelCount = 0;
    initialPostCount = 0;
    initialPostCollectionCount = 0;
    
    receivedPostCount = 0;
    receivedPostCollectionCount = 0;
    receivedReelsCount = 0;
    receivedTemplateCount = 0;

    

    serverDataReference = null;
   
    
    getData(initialTotalCount,totalTemplateLimit,initialPostCount,initialPostCollectionCount,initialReelCount){
        this.initialTotalCount = (initialTotalCount+1);
        this.totalTemplateLimit = totalTemplateLimit;
        this.initialPostCount = (initialPostCount+1);
        this.initialPostCollectionCount = (initialPostCollectionCount+1);
        this.initialReelCount = (initialReelCount+1);
        this.createFormData();
    }

    createFormData(){
   let formDataObject = new FormData();
    formDataObject.append('initialTotalCount',this.initialTotalCount);
    formDataObject.append('totalTemplateCount',this.totalTemplateLimit);
    formDataObject.append('initialHomemCount',contentManagement.totalHomeTemplate+1);
    formDataObject.append('initialPostmCount',contentManagement.totalPostTemplate+1);
    formDataObject.append('initialReelmCount',contentManagement.totalReelTemplate+1);
    formDataObject.append('initialPostCount',this.initialPostCount);
    formDataObject.append('initialPostCollectionCount',this.initialPostCollectionCount);
    formDataObject.append('initialReelsCount',this.initialReelCount);
    formDataObject.append('userId',userClass.getUserId());
    formDataObject.append('pageType',contentManagement.currentPage);
    this.getContent(formDataObject);
    }

   async getContent(file){
    contentManagement.isServerProcessing = true;
    let serverResponse =  await fetch('../BackendContentGeneration/contentGenerate.php',{
        method:'POST',
        body:file
     });

     let tempResult = await serverResponse.json();
    
     this.serverDataReference = tempResult;
     let totalGeneratedCount = tempResult.totalDeliveryBox;
    
     if(totalGeneratedCount == 0){
        if(lazyLoadingObject.isInsWatching == true){
            lazyLoadingObject.isInsWatching = false;
            lazyLoadingObject.observingReference.disconnect();
        }
     }
      else{
        if(this.serverDataReference.currentPage == 'home'){
           
            contentManagement.totalHomeTemplate += this.serverDataReference.totalDeliveryBox;
            homePageMainContainer.insertAdjacentHTML('beforeend',tempResult.deliveryContent);//.innerHTML += ;
        }
        else if(this.serverDataReference.currentPage == 'reels'){
            contentManagement.totalReelTemplate += this.serverDataReference.totalDeliveryBox;
            reelPageMainContainer.insertAdjacentHTML('beforeend',tempResult.deliveryContent);//.innerHTML += tempResult.deliveryContent;
        }
        else{
            contentManagement.totalPostTemplate += this.serverDataReference.totalDeliveryBox;
            postPageMainContainer.insertAdjacentHTML('beforeend',tempResult.deliveryContent);//.innerHTML += tempResult.deliveryContent;
        }
      
        let totalPost = (tempResult.totalPost);
        let totalCollectionPost = tempResult.totalPostCollection;
        let totalReels = tempResult.totalReels;
        lazyLoadingObject.getData(totalGeneratedCount,totalPost,totalCollectionPost,totalReels);
      }

      contentManagement.isServerProcessing = false;
       
    }
        
    }
