
const homePage = document.querySelector('.home');

const postPage = document.querySelector('.post');

const reelsPage = document.querySelector('.reels');

const uploadPage = document.querySelector('.create');

const accountPages = document.querySelector('.account');

const headerContainer = document.getElementById('header');


class ContentManagement{

  isDownloading = false;

  isServerProcessing = false;

    currentPage = null;
    previousPage = null;

    homeCurrentElement = null;
    postCurrentElement = null;
    reelCurrentElement = null;

    totalHomeTemplate = 0;
    totalReelTemplate = 0;
    totalPostTemplate = 0;

    totalReelTemplate = 0;

    IsHomeEventAdd = false;
    IsPostEventAdd = false;
    IsReelEventAdd = false;

    AccountPlayCurrentPage = null;
    IsAccountPostEventAdd = false;
    IsAccountReelsEventAdd = false;
    IsAccountPlayActive = false;
    

  addEvents(){
    homePage.addEventListener('click',()=>{
if(this.isServerProcessing){
  designCardObject.serverBusy();
  return;
}

      this.showHeader();
      this.destroy2WayContainersData();
      this.stopMainIns();  
      this.stopPreviousTemplate();  
       this.swapContents('home'); 
   
       this.activateLazyMusic(); 
      if(this.homeCurrentElement){
   
        this.homeCurrentElement.scrollIntoView({ behavior: "auto", block: "center" });
      }
      else{
        window.scrollTo(0, 0);
      }


      
    });
    postPage.addEventListener('click',()=>{
      if(this.isServerProcessing){
        designCardObject.serverBusy();
        return;
      }
      this.showHeader();
      this.destroy2WayContainersData();
      this.stopMainIns(); 
      this.stopPreviousTemplate();
        this.swapContents('post');
        this.activateLazyMusic();
        if(this.postCurrentElement){
          this.postCurrentElement.scrollIntoView({ behavior: "smooth", block: "start" });
        }
        else{
          window.scrollTo(0, 0);
        }
       
        
     });
     reelsPage.addEventListener('click',()=>{
      if(this.isServerProcessing){
        designCardObject.serverBusy();
        return;
      }
      this.showHeader();
      this.destroy2WayContainersData();
      this.stopMainIns(); 
      this.stopPreviousTemplate();
        this.swapContents('reels');
       
        this.activateLazyMusic();
        if(this.reelCurrentElement){
          this.reelCurrentElement.scrollIntoView({ behavior: "smooth", block: "start" });
        }
        else{
          window.scrollTo(0, 0);
        }
     });
     uploadPage.addEventListener('click',()=>{
      if(this.isDownloading){
        designCardObject.displayUploadsExist();
        return;
    }
      this.showHeader();
      this.stopPreviousTemplate();
      appearUploadPage();
     });

     accountPages.addEventListener('click',()=>{
      this.hideHeader();
      this.destroy2WayContainersData();
      this.stopMainIns(); 
      this.swapContents('account');
      this.stopPreviousTemplate();
      this.hidePages();
      this.showPage();

    
      openInitialPost();
      openFinalPost();
     hideOwnReelsContainer();
      hideSavedPostContainer();
      hideSavedReelsContainer();
      showOwnPostContainer();
    
      lazyLoad2Object.smallBoxCurrentType = 'myPost';
      lazyLoad2Object.smallBoxCurrentItem = 'post';
      lazyLoad2Object.generateContent();
     });
  }

  stopPreviousTemplate(){
   let current = objectMute.currentPlay||null;
   if(current != null){
      let parent = current.parentElement;
      let video = parent.querySelector('.videoStyle');
      let audio = parent.querySelector('.audioClass');
      if(video || audio){
        if(video){
         video.pause();
        }
        else{
         audio.pause();
        }
      }
   }0
  }

  hideHeader(){
    headerContainer.style.display = 'none';
  }

  showHeader(){
    headerContainer.style.display = 'flex';
  }


  destroy2WayContainersData(){
    this.IsAccountPlayActive = false;
    savedPostPlay.initialViewElement = null;
    savedPostPlay.nativeContentType = null;
    savedPostPlay.initiallySelectedItemCount = 0;
    savedPostPlay.startingTemplate = 0; 
    savedPostPlay.endingTemplate = 0; 
    savedPostPlay.requestCount = 0;  

    savedPostPlay.prevLazyLoadPosition = null;   
    savedPostPlay.nextLazyLoadPosition = null;   


    savedPostPlay.nextLoadCount = 0;

    savedPostPlay.serverData = null;





    savedPostPlay.startTotalTemplate = 0;
    savedPostPlay.totalTemplate = 0;
    savedPostPlay.startPostCount = 0;
    savedPostPlay.startPostCollectionCount = 0;
    savedPostPlay.startReelsCount = 0;
  
    savedPostPlay.endPostCount = 0;
    savedPostPlay.endPostCollectionCount = 0;
    savedPostPlay.endReelsCount = 0;
  

    savedPostPlay.prevLazyLoadCondition = false;
    savedPostPlay.nextLazyLoadCondition = false;

  savedPostPlay.prevLazyLoadReference= null;
  savedPostPlay.nextLazyLoadReference = null;

  savedPostPlay.operation = null;
  savedPostPlay.pageType = null;
  savedPostPlay.itemId = null;
  savedPostPlay.itemPosition = null;
    savedPostPlay.nextStopObserver();
      savedPostPlay.prevStopObserver();
  }

  stopMainIns(){
    if(lazyLoadingObject.isInsWatching){
      lazyLoadingObject.isInsWatching = false;
      lazyLoadingObject.observingReference.disconnect();
    }
  }

  hidePages(){
    if(this.previousPage == 'home'){
      homePageMainContainer.style.height = '0px';
      homePageMainContainer.style.width = '0px';
      homePageMainContainer.style.margin = '0px 0px 0px -500px';
      
    }
    else if(this.previousPage == 'post'){
      postPageMainContainer.style.height = '0px';
      postPageMainContainer.style.width = '0px';
      postPageMainContainer.style.margin = '0px 0px 0px -500px';
    }
    else if(this.previousPage == 'reels'){
      reelPageMainContainer.style.height = '0px';
      reelPageMainContainer.style.width = '0px';
      reelPageMainContainer.style.margin = '0px 0px 0px -500px';
    }
    else if(this.previousPage == 'accountReels'){
      accountReelMainContainer.style.height = '0px';
      accountReelMainContainer.style.width = '0px';
      accountReelMainContainer.style.margin = '0px 0px 0px -500px';
    }
    else if(this.previousPage == 'accountPost'){
      accountPostMainContainer.style.height = '0px';
      accountPostMainContainer.style.width = '0px';
      accountPostMainContainer.style.margin = '0px 0px 0px -500px';
    }
    else if(this.previousPage == 'account'){
      accountPage.style.height = '0px';
      accountPage.style.width = '0px';
      accountPage.style.margin = '-1000px 0px 0px 0px';
    }
  }

  showPage(){
    if(this.currentPage == 'home'){
      homePageMainContainer.style.height = 'auto';
      homePageMainContainer.style.width = 'auto';
      homePageMainContainer.style.margin = '0px';
    }
    else if(this.currentPage == 'post'){
      postPageMainContainer.style.height = 'auto';
      postPageMainContainer.style.width = 'auto';
      postPageMainContainer.style.margin = '0px';
    }
    else if(this.currentPage == 'reels'){
      reelPageMainContainer.style.height = 'auto';
      reelPageMainContainer.style.width = 'auto';
      reelPageMainContainer.style.margin = '0px';
    }
    else if(this.currentPage == 'accountReels'){
      accountReelMainContainer.style.height = 'auto';
      accountReelMainContainer.style.width = 'auto';
      accountReelMainContainer.style.margin = '0px';
    }
    else if(this.currentPage == 'accountPost'){
      accountPostMainContainer.style.height = 'auto';
      accountPostMainContainer.style.width = 'auto';
      accountPostMainContainer.style.margin = '0px';
    }
    else if(this.currentPage == 'account'){
      accountPage.style.height = 'auto';
      accountPage.style.width = '100vw';
      accountPage.style.margin = '0px';
    }
  }

  closeAccountPage(){
    let temp = this.currentPage; //acc
      this.currentPage = this.previousPage; //home
      this.previousPage = temp; //acc
    this.hidePages();
    this.showPage();
  }
  swapContents(value){
   if(value != this.currentPage){
      let temp = this.currentPage;
      this.currentPage = value;
      this.previousPage = temp;
      this.hidePages();
      this.showPage();
   }
  }

  activateLazyMusic(){
    lazyLoadingObject.controlToGetCalculate();
    switch(this.currentPage){
      case 'home':{
        if(!(this.IsHomeEventAdd)){
          this.IsHomeEventAdd = true;
          objectMute.activate();
        }
        return;
      }
      case 'post':{
        if(!(this.IsPostEventAdd)){
         this.IsPostEventAdd = true;
          objectMute.activate();
        }
        return;
      }
      case 'reels':{
        if(!(this.IsReelEventAdd)){
         this.IsReelEventAdd = true;
          objectMute.activate();
        }
        return;
      }
      default:{
        alert('Bad Request');
      }
    }
   }
    
}


