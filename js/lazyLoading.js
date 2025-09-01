class LazyLoading{
    totalTemplate = 0;
    totalPostTemplate = 0;
    limitTemplate = 0;
    totalPostCollectionTemplate = 0;
    totalReelsTemplate = 0;
   
    watchTemplate = 0;
    observingReference = null;
    observingClass = null;
    currentPage = null;
    isInsWatching = false;

    getData(totalTemplate,postTemplate,postCollectionTemplate,reelsTemplate){
        this.totalTemplate += totalTemplate;
        this.totalPostTemplate += postTemplate;
        this.totalPostCollectionTemplate += postCollectionTemplate;
        this.totalReelsTemplate += reelsTemplate;
        this.calculateWatchPoint();
    }

    calculateWatchPoint(){
        
        if(contentManagement.currentPage == 'home'){
            
            if(contentManagement.totalHomeTemplate >= 5){
                this.watchTemplate = contentManagement.totalHomeTemplate - 2;
                
                this.observingClass = homePageMainContainer.querySelector(`.homem-${this.watchTemplate}`);
             
                this.loadTemplate();
            }
        }
        else if(contentManagement.currentPage == 'post'){
            if(fetchClassObject.serverDataReference.totalDeliveryBox >= 3){
                this.watchTemplate = contentManagement.totalPostTemplate - 2;
               
                this.observingClass = postPageMainContainer.querySelector(`.postm-${this.watchTemplate}`);
               
                this.loadTemplate();
            }
        }
        else if(contentManagement.currentPage == 'reels'){
            if(fetchClassObject.serverDataReference.totalDeliveryBox >= 3){
                this.watchTemplate = contentManagement.totalReelTemplate - 2;
                this.observingClass = reelPageMainContainer.querySelector(`.reelm-${this.watchTemplate}`);
                this.loadTemplate();
            }
        }
       
    }

   
    loadTemplate(){
    this.isInsWatching = true;
     let observer = new IntersectionObserver((entries)=>{

        entries.forEach((temp)=>{
        
         if(temp.isIntersecting){
            this.observingReference.disconnect();
            this.isInsWatching = false;
            this.getContent();
            
           
         }
        });
    },{
        root:null,
        rootMargin:'0px',
        threshold:0.3
     });
   
     observer.observe(this.observingClass);
     this.observingReference = observer;
    }

    controlToGetCalculate(){
        if(contentManagement.currentPage == 'home'){
            if(homePageMainContainer.innerHTML == ''){
                this.getContent();
            }
            else{
                this.calculateWatchPoint();
            }
        }
        else if(contentManagement.currentPage == 'post'){
            if(postPageMainContainer.innerHTML == ''){
                this.getContent();
            }
            else{
                
                this.calculateWatchPoint();
               
            }
        }
        else if(contentManagement.currentPage == 'reels'){
            if(reelPageMainContainer.innerHTML == ''){
                this.getContent();
            }
            else{
                this.calculateWatchPoint();
            }
        }
    }

    getContent(){
      
        switch(contentManagement.currentPage){
            case 'home':{
                this.limitTemplate = 5;
                break;
            }
            case 'reels':{
                this.limitTemplate = 6;
                 break;
             }
             case 'post':{
                 this.limitTemplate = 6;
             }
        }
      
        fetchClassObject.getData(this.totalTemplate,this.limitTemplate,this.totalPostTemplate,this.totalPostCollectionTemplate,this.totalReelsTemplate);
        
    }
}