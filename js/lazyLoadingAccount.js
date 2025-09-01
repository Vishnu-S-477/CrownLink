class LazyLoadingAccount{
    smallBoxOwnTotalTemplate = 0;
    smallBoxOwnPostCount = 0;
    smallBoxOwnPostCollection = 0;
    smallBoxOwnReelsCount =0;

    smallBoxSavedTotalTemplate = 0;
    smallBoxSavedPostCount = 0;
    smallBoxSavedPostCollection = 0;
    smallBoxSavedReelsCount =0; 

    watchPointCount = null;
    watchPointElement = null;

    isServerProcessing = false;


    smallBoxCurrentType = null;//  'myPost'

    smallBoxCurrentItem = null; // 'post'

    smallToPlay = null;
    
    operation = null;

    isInsOn = false;
    lazyLoadReference = null;

    

    generateContent(){
        this.retrieveData();
    }

    

    calculateWatchPoint(){
       
            
            if(this.smallBoxCurrentType == 'myPost'){
                if(this.smallBoxCurrentItem == 'post'){
                        this.watchPointCount = ((this.smallBoxOwnTotalTemplate)-2);
                        this.watchPointElement = ownPostParentContainer.querySelector(`.posts-${this.watchPointCount}`);
                        this.activateINSO();
                }
                else if(this.smallBoxCurrentItem == 'reels'){
                    
                        this.watchPointCount = ((this.smallBoxOwnReelsCount)-2);
                        this.watchPointElement = ownReelsParentContainer.querySelector(`.reels-${this.watchPointCount}`);
                      
                        this.activateINSO();
                    
                }
            }
            else if(this.smallBoxCurrentType == 'saved'){
                if(this.smallBoxCurrentItem == 'post'){
                  
                        this.watchPointCount = ((this.smallBoxSavedPostCount+this.smallBoxSavedPostCollection)-2);
                        this.watchPointElement = savedPostParentContainer.querySelector(`.posts-${this.watchPointCount}`);

                        this.activateINSO();
                }
                else if(this.smallBoxCurrentItem == 'reels'){
                        this.watchPointCount = ((this.smallBoxSavedReelsCount)-2);
                        this.watchPointElement = savedReelsParentContainer.querySelector(`.reels-${this.watchPointCount}`);
                        this.activateINSO();
                }
            }
    }

    stopObserver(){
        if(this.isInsOn){
            this.isInsOn = false;
            this.lazyLoadReference.disconnect();
           
        } 
    }

    activateINSO(){
       
        this.isInsOn = true;
        let insObject = new IntersectionObserver((entries)=>{
           entries.forEach((entry)=>{
            if(entry.isIntersecting) {
                this.stopObserver();
                this.retrieveData();
            }
           });
        },{
            root:null,
            rootMargin:'0px',
            threshold:0.1
        });

        insObject.observe(this.watchPointElement);
        this.lazyLoadReference =  insObject;
    }


   async retrieveData(){

    let  formData = new FormData();
    formData.append('operation',this.smallBoxCurrentType);
    formData.append('contentType',this.smallBoxCurrentItem);
    formData.append('userId',userClass.getUserId());
    if(this.smallBoxCurrentType == 'myPost'){
        formData.append('initialCount',this.smallBoxOwnTotalTemplate+1);
        formData.append('postCount',this.smallBoxOwnPostCount+1);
        formData.append('postCollectionCount',this.smallBoxOwnPostCollection+1);
        formData.append('reelsCount',this.smallBoxOwnReelsCount+1);
    }
    else{
        formData.append('initialCount',this.smallBoxSavedTotalTemplate+1);
        formData.append('postCount',this.smallBoxSavedPostCount+1);
        formData.append('postCollectionCount',this.smallBoxSavedPostCollection+1);
        formData.append('reelsCount',this.smallBoxSavedReelsCount+1);
    }
     
    this.isServerProcessing = true;
     let serverResponse =   await fetch('../BackendContentGeneration/accountContentGenerate.php',{
        method:'POST',
        body:formData
     });

       let result = await serverResponse.json();

       
       
        if(parseInt(result.totalDeliveredBox) == 0){
            this.isServerProcessing = false;
            this.stopObserver();
            return;
        }

        this.updateServerDataToObject(result);


       
      
    }

    updateServerDataToObject(result){
        if(this.smallBoxCurrentType == 'myPost'){
            if(this.smallBoxCurrentItem == 'post'){
              this.smallBoxOwnPostCount += result.totalPostCount;
              this.smallBoxOwnPostCollection += result.totalPostCollectionCount;
              ownPostParentContainer.insertAdjacentHTML('beforeend',result.deliveryContent);
              this.smallBoxOwnTotalTemplate += result.totalDeliveredBox;
            }
            else{      
                this.smallBoxOwnReelsCount += result.totalDeliveredBox;
                ownReelsParentContainer.insertAdjacentHTML('beforeend',result.deliveryContent);
            }
        }
        else{
            if(this.smallBoxCurrentItem == 'post'){
                this.smallBoxSavedPostCount += result.totalPostCount;
                this.smallBoxSavedPostCollection += result.totalPostCollectionCount;
                savedPostParentContainer.insertAdjacentHTML('beforeend',result.deliveryContent);
                this.smallBoxSavedTotalTemplate += result.totalDeliveredBox;
                
              }
              else{
                  this.smallBoxSavedReelsCount += result.totalDeliveredBox;
                  savedReelsParentContainer.insertAdjacentHTML('beforeend',result.deliveryContent);
                  
              }
        }

        if(result.totalDeliveredBox <= 2){
            this.isServerProcessing = false;
          return;
        }
        else{
            this.calculateWatchPoint();
            this.isServerProcessing = false;
        }
    }



}
