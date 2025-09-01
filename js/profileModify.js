const hiddenInput = document.querySelector('.hiddenInput');
const imageHiddenInput = document.querySelector('.profileFileUpload');
const profileEditIcon = document.querySelector('.profileEditIcon');
const editIcon1 = document.querySelector('.userNameEditIcon');
const editIcon2 = document.querySelector('.userIdEditIcon');
const userNameInputContainer = document.querySelector('.userNameInputContainer');
const userNameInput = document.querySelector('.userNameInput');
const userNameFeedBack = document.querySelector('.userNameFeedBack');
const userIdInputContainer = document.querySelector('.userIdInputContainer');
const userIdInput = document.querySelector('.userIdInput');
const userIdFeedBack = document.querySelector('.userIdFeedBack');
const saveCancelButtonContainer = document.querySelector('.saveCancelButtonContainer');
const cancelButton = document.querySelector('.cancelButton');
const saveButton = document.querySelector('.saveButton');
const profile = document.querySelector('.profileImageStyle');
const userName = document.querySelector('.userNameStyle');
const userId = document.querySelector('.userIdStyle');

const accountCloseButton = document.querySelector('.accountCloseButton');

const ownPostParentContainer = document.querySelector('.ownPostParentContainer');
const savedPostParentContainer = document.querySelector('.savedPostParentContainer');
const ownReelsParentContainer = document.querySelector('.ownReelsParentContainer');
const savedReelsParentContainer = document.querySelector('.savedReelsParentContainer');

let time = 0;


class Account{
    userName = null;;
    userId = null;
    imageObject = null;
    userIdFlag = null;
    formData = null;
    profileUrl = null;
    updatedProfileUrl = null;
    constructor(){
         this.userName = userClass.getUserName();
         this.userId = userClass.getUserId();
         this.retrieveInitialData();
    }
    addEvents(){
        editIcon1.addEventListener('click',()=>{
            this.toggleUserName();
            saveCancelButtonContainer.style.display = 'flex';
        });
        editIcon2.addEventListener('click',()=>{
            this.toggleUserId();
            saveCancelButtonContainer.style.display = 'flex';
        });
        userNameInput.addEventListener('keyup',()=>{
            this.timer('userName');
        });
        userIdInput.addEventListener('keyup',async ()=>{
           this.timer('userId');
        });

        profileEditIcon.addEventListener('click',()=>{
            imageHiddenInput.click();
        });
        imageHiddenInput.addEventListener('change',()=>{
            if(!(imageHiddenInput.files[0].type == 'image/jpeg' || 'image/png' || 'image/gif' || 'image/webp' || 'image/svg+xml' || 'image/bmp' || 'image/tiff' || 'image/x-icon' || 'image/heif')){
                alert('upload only images');
                return;
            }
           
            this.imageObject = imageHiddenInput.files[0];
            this.updatedProfileUrl = URL.createObjectURL(this.imageObject);
            profile.src = this.updatedProfileUrl;
            saveCancelButtonContainer.style.display = 'flex';
            imageHiddenInput.value = '';
        });
        saveButton.addEventListener('click',()=>{
            this.preValidateUpload();
        });
        cancelButton.addEventListener('click',()=>{
            this.cancelProcess();
        });
        accountCloseButton.addEventListener('click',()=>{
            contentManagement.showHeader();
            this.clearAccountPage();
        });
    }

     clearAccountPage(){
        contentManagement.closeAccountPage();
            ownPostParentContainer.innerHTML = '';
            savedPostParentContainer.innerHTML = '';
            ownReelsParentContainer.innerHTML = '';
            savedReelsParentContainer.innerHTML = '';
            lazyLoad2Object.stopObserver();
            lazyLoad2Object.smallBoxOwnTotalTemplate = 0;
        lazyLoad2Object.smallBoxOwnPostCount = 0;
        lazyLoad2Object.smallBoxOwnPostCollection = 0;
        lazyLoad2Object.smallBoxOwnReelsCount = 0;

        lazyLoad2Object.smallBoxSavedTotalTemplate = 0;
        lazyLoad2Object.smallBoxSavedPostCount = 0;
        lazyLoad2Object.smallBoxSavedPostCollection = 0;
        lazyLoad2Object.smallBoxSavedReelsCount = 0;

        lazyLoad2Object.watchPointCount = null;
        lazyLoad2Object.watchPointElement = null;
        lazyLoad2Object.lazyLoad2Object = null;

        lazyLoad2Object.realTimeSqlDeliveredCount = 0;

        lazyLoad2Object.smallBoxCurrentType = null;

        lazyLoad2Object.smallBoxCurrentItem = null;

        lazyLoad2Object.smallToPlay = null;

        lazyLoad2Object.operation = null;
       
     }

    toggleUserName(){
        let userNameDisplay = getComputedStyle(userName).display;
        if(userNameDisplay == 'none'){
            userNameInputContainer.style.display = 'none';
            userName.style.display = 'inline';
        }
        else{
            userName.style.display = 'none';
            userNameInputContainer.style.display = 'inline';
        }
    }
    toggleUserId(){
        let userIdDisplay = getComputedStyle(userId).display;
        if(userIdDisplay == 'none'){
            userIdInputContainer.style.display = 'none';
            userId.style.display = 'inline';
        }
        else{
            userId.style.display = 'none';
            userIdInputContainer.style.display = 'inline';
        }
    }

  

    timer(temp){
        clearTimeout(time);
      this.time = setTimeout(()=>{
       if(temp == 'userName'){
        this.validateUserName();
       }
       else{
        this.validateUserId();
       }
      },200);
    }

   async retrieveInitialData(){
    let formData = new FormData();
    formData.append('userId',this.userId);
    let serverResponse =   await fetch('../initialProfileLoader.php',{
        method:'POST',
        body:formData
    });
    this.profileUrl = await serverResponse.text();
    profile.src = this.profileUrl;
    userName.innerHTML = this.userName;
    userId.innerHTML = this.userId;
    }

    validateUserName(){
        
       let typedData =  userNameInput.value;
       if(typedData.length == 0){
        userNameInput.classList.remove('addGreenBorder');
        userNameFeedBack.classList.remove('addPositiveFeedBack');
        userNameInput.classList.add('addRedBorder');
        userNameFeedBack.classList.add('addNegativeFeedBack');
        userNameFeedBack.innerHTML = 'Please Enter User Name';
        return false;
       }
       else{
        userNameInput.classList.remove('addRedBorder');
        userNameFeedBack.classList.remove('addNegativeFeedBack');
        userNameInput.classList.add('addGreenBorder');
        userNameFeedBack.classList.add('addPositiveFeedBack');
        userNameFeedBack.innerHTML = '';
        return true;
       }
    }

   async validateUserId(){
      let typedData =   userIdInput.value;
      if(userIdInput.value === userClass.getUserId()){
        userIdInput.classList.remove('addRedBorder');
        userIdFeedBack.classList.remove('addNegativeFeedBack');
        userIdInput.classList.add('addGreenBorder');
        userIdFeedBack.classList.add('addPositiveFeedBack');
        userIdFeedBack.innerHTML = '';
         return true;
     }
     else if(typedData.length == 0){
        userIdInput.classList.remove('addGreenBorder');
        userIdFeedBack.classList.remove('addPositiveFeedBack');
        userIdInput.classList.add('addRedBorder');
        userIdFeedBack.classList.add('addNegativeFeedBack');
        userIdFeedBack.innerHTML = 'Please Enter User Id';
        return false;
      }
      else if(typedData.length >= 5 && typedData.length <= 9){
       await this.checkExistUserId(typedData);
       if(this.userIdFlag == 'userIdNotExist'){
        userIdInput.classList.remove('addRedBorder');
        userIdFeedBack.classList.remove('addNegativeFeedBack');
        userIdInput.classList.add('addGreenBorder');
        userIdFeedBack.classList.add('addPositiveFeedBack');
        userIdFeedBack.innerHTML = '';
        return true;
       }
       else{
        userIdInput.classList.remove('addGreenBorder');
        userIdFeedBack.classList.remove('addPositiveFeedBack');
        userIdInput.classList.add('addRedBorder');
        userIdFeedBack.classList.add('addNegativeFeedBack');
        userIdFeedBack.innerHTML = 'userId Already Exist';
        return false;
       }
      }
      else{
        userIdInput.classList.remove('addGreenBorder');
        userIdFeedBack.classList.remove('addPositiveFeedBack');
        userIdInput.classList.add('addRedBorder');
        userIdFeedBack.classList.add('addNegativeFeedBack');
        userIdFeedBack.innerHTML = 'userId  5 - 9 words';
        return false;
    }
    }

    async checkExistUserId(id){
   let serverResponse =  await fetch('../BackendAuthentication/SignupValidation.php',{
        method:'POST',
        header:{'Content-Type':'application/json'},
        body:JSON.stringify({'userId':id})
     });
      
     let result = await serverResponse.text();
    this.userIdFlag = result;
    }

    prepareData(){
    
     this.userName = (userNameInput.value != '')?userNameInput.value.trim():userName.innerHTML;
     this.userId = (userIdInput.value != '')?userIdInput.value.trim():userId.innerHTML;
     let formObject = new FormData();
    (this.imageObject != null)?formObject.append('profileData',this.imageObject):formObject.append('profileData','');
     formObject.append('userName',this.userName);
     formObject.append('userId',this.userId);
     formObject.append('pastUserId',userClass.getUserId());
     formObject.append('pastUserName',userClass.getUserName());
     formObject.append('profileDataExtension',(this.imageObject != null)?this.imageObject.type:'');
     this.formData = formObject;
     this.uploadToServer();
    }

   async preValidateUpload(){
    let initialUserName = userName.innerHTML;
    let initialUserNameCondition = (initialUserName.length == 0)?false:true;
    let initialUserId = userId.innerHTML;
    let initialUserIdCondition = (initialUserId.length != 0)?true:false;
        
            
            if(userNameInput.value.length == 0){
                if(!(initialUserNameCondition)){
                    alert('error in input');
                    return;
                }
            }
            else{
              if(!(this.validateUserName())){
                alert('error in input');
                return;
              }
            }
            
            
            
            if(userIdInput.value.length == 0){
                if(!(initialUserIdCondition)){
                    alert('error in input');
                    return;
                }

                
            }
            else{
                if(!(await this.validateUserId())){
                    alert('error in input');
                    return;
                }
                
            }
            this.prepareData();
        }
        
    

    async uploadToServer(){
       let serverResponse =  await fetch('../accountModify.php',{
            method:'POST',
            body:this.formData
        });
        let result = await serverResponse.text();
     
       
        userIdInputContainer.style.display = 'none';
        userId.style.display = 'inline';
        userNameInputContainer.style.display = 'none';
        userName.style.display = 'inline';
        userId.innerHTML = this.userId
        userName.innerHTML = this.userName
      saveCancelButtonContainer.style.display = 'none';
        
    }
    cancelProcess(){
        profile.src = this.profileUrl;
        userName.innerHTML = userClass.getUserName();
        userId.innerHTML = userClass.getUserId();
        userIdInputContainer.style.display = 'none';
        userId.style.display = 'inline';
        userNameInputContainer.style.display = 'none';
        userName.style.display = 'inline';
        saveCancelButtonContainer.style.display = 'none';
    }
}

    
const postViewParentContainer = document.querySelector('.ownPostParentContainer');
const reelViewParentContainer = document.querySelector('.ownReelsParentContainer');
const postsavedViewParentContainer = document.querySelector('.savedPostParentContainer');
const reelsavedViewParentContainer = document.querySelector('.savedReelsParentContainer');

class AddRemoveItem{

    events(){
        postViewParentContainer.addEventListener('click',(e)=>{
            if(e.target.classList.contains('removeItemOption')){
                removeDataObject.getElementData(e);
            }
            else if(e.target.classList.contains('addRemoveBgmOption')){
                removeAddBgmObject.getElementData(e);
            }
            else if(e.target.classList.contains('accountMenuIconStyle')){
                this.removeThreeDotShowDeleteOption(e);
            }
            else if(e.target.classList.contains('removeItemsCloseButton')){
                this.showThreeDotRemoveDeleteOption(e);
            }
            else if(e.target.classList.contains('imageVideoStyle')){
                savedPostPlay.playReelPost(e.target);
            }
            
        });
        reelViewParentContainer.addEventListener('click',(e)=>{
           
            if(e.target.classList.contains('removeItemOption')){
                removeDataObject.getElementData(e);
            }
            else if(e.target.classList.contains('accountMenuIconStyle')){
                this.removeThreeDotShowDeleteOption(e);
            }
            else if(e.target.classList.contains('removeItemsCloseButton')){
                this.showThreeDotRemoveDeleteOption(e);
            }
            else if(e.target.classList.contains('imageVideoStyle')){
               
                savedPostPlay.playReelPost(e.target);
            }
            
        });

        postsavedViewParentContainer.addEventListener('click',(e)=>{

           if(e.target.classList.contains('removeItemOption')){
            removeDataObject.getElementData(e);
           }
            else if(e.target.classList.contains('accountMenuIconStyle')){
               this.removeThreeDotShowDeleteOption(e);
            }
            else if(e.target.classList.contains('removeItemsCloseButton')){
                this.showThreeDotRemoveDeleteOption(e);
            }
            else if(e.target.classList.contains('imageVideoStyle')){
                savedPostPlay.playReelPost(e.target);
            }
            
        });

        reelsavedViewParentContainer.addEventListener('click',(e)=>{
           
            if(e.target.classList.contains('accountMenuIconStyle')){
                this.removeThreeDotShowDeleteOption();
            }
            else if(e.target.classList.contains('removeItemsCloseButton')){
                this.showThreeDotRemoveDeleteOption();
            }
            else if(e.target.classList.contains('imageVideoStyle')){
              
                  savedPostPlay.playReelPost(e.target);
            }
            else{
                alert('invalid');
            }
            
        });
    }


    removeThreeDotShowDeleteOption(e){
        let subParentContainer = e.target.closest('.childBox');
        let threeDot = subParentContainer.querySelector('.accountMenuIconStyle');
        let optionToRemoveParent = subParentContainer.querySelector('.optionToRemoveParent');
        threeDot.style.height = '0px';
        threeDot.style.width = '0px';
        threeDot.style.margin = '0px -500px 0px 0px';
        optionToRemoveParent.style.height = 'auto';
        optionToRemoveParent.style.width = '125px';
        optionToRemoveParent.style.margin = '0px';
    }
    showThreeDotRemoveDeleteOption(e){
        let subParentContainer = e.target.closest('.childBox');
                let threeDot = subParentContainer.querySelector('.accountMenuIconStyle');
                let optionToRemoveParent = subParentContainer.querySelector('.optionToRemoveParent');
                optionToRemoveParent.style.height = '0px';
                optionToRemoveParent.style.width = '0px';
                optionToRemoveParent.style.margin = '-5000px 0px 0px 0px';
                threeDot.style.height = '30px';
                threeDot.style.width = '30px';
                threeDot.style.margin = '0px';
    }

   
}

    const initialMyPostWrapper = document.querySelector('.initialMyPostWrapper');
    const initialPostImageStyle = document.querySelector('.initialPostImageStyle');
    const initialSaveWrapper = document.querySelector('.initialSaveWrapper');
    const initialSaveImageStyle = document.querySelector('.initialSaveImageStyle');




    const finalPostWrapper = document.querySelector('.finalPostWrapper');
    const finalPostImageStyle = document.querySelector('.finalPostImageStyle');
    const finalReelsWrapper = document.querySelector('.finalReelsWrapper');
    const finalReelsImageStyle = document.querySelector('.finalReelsImageStyle');

 initialMyPostWrapper.addEventListener('click',()=>{
    if(lazyLoad2Object.isServerProcessing){
        designCardObject.serverBusy();
        return;
    }
    if(lazyLoad2Object.isInsOn){
        lazyLoad2Object.stopObserver();
    }
  openInitialPost();
  openFinalPost();
  lazyLoad2Object.smallBoxCurrentType = 'myPost';
  lazyLoad2Object.smallBoxCurrentItem = 'post';
  lazyLoad2Object.generateContent();
  hideOwnReelsContainer();
  hideSavedPostContainer();
  hideSavedReelsContainer();
  showOwnPostContainer();
 });

 initialSaveWrapper.addEventListener('click',()=>{
    if(lazyLoad2Object.isServerProcessing){
        designCardObject.serverBusy();
        return;
    }
    if(lazyLoad2Object.isInsOn){
        lazyLoad2Object.stopObserver();
    }
  openInitialSave();
  openFinalPost();
  lazyLoad2Object.smallBoxCurrentType = 'saved';
  lazyLoad2Object.smallBoxCurrentItem = 'post';
  lazyLoad2Object.generateContent();
  hideOwnPostContainer();
  hideOwnReelsContainer();
  hideSavedReelsContainer();
  showSavedPostContainer();
 });

 finalPostWrapper.addEventListener('click',()=>{
    if(lazyLoad2Object.isServerProcessing){
        designCardObject.serverBusy();
        return;
    }
    if(lazyLoad2Object.isInsOn){
        lazyLoad2Object.stopObserver();
    }
  openFinalPost();
  if(lazyLoad2Object.smallBoxCurrentType == 'myPost'){
    lazyLoad2Object.smallBoxCurrentItem = 'post';
    lazyLoad2Object.generateContent();
    hideOwnReelsContainer();
    hideSavedPostContainer();
    hideSavedReelsContainer();
    showOwnPostContainer();
  }
  else if(lazyLoad2Object.smallBoxCurrentType == 'saved'){
    lazyLoad2Object.smallBoxCurrentItem = 'post';
    lazyLoad2Object.generateContent();
    hideOwnPostContainer();
    hideOwnReelsContainer();
    hideSavedReelsContainer();
    showSavedPostContainer();
  }
 });

 finalReelsWrapper.addEventListener('click',()=>{
    if(lazyLoad2Object.isServerProcessing){
        designCardObject.serverBusy();
        return;
    }
    if(lazyLoad2Object.isInsOn){
        lazyLoad2Object.stopObserver();
    }
    
  openFinalReels();
  if(lazyLoad2Object.smallBoxCurrentType == 'myPost'){
    lazyLoad2Object.smallBoxCurrentItem = 'reels';
    lazyLoad2Object.generateContent();
    hideOwnPostContainer();
    hideSavedPostContainer();
    hideSavedReelsContainer();
    showOwnReelsContainer();
   
  }
  else if(lazyLoad2Object.smallBoxCurrentType == 'saved'){
    lazyLoad2Object.smallBoxCurrentItem = 'reels';
    lazyLoad2Object.generateContent();
    hideOwnPostContainer();
    hideSavedPostContainer();
    hideOwnReelsContainer();
    showSavedReelsContainer();
  }
 });


function openInitialPost(){
  initialMyPostWrapper.style.borderTop = '2px solid rgb(17, 16, 16)';
  initialMyPostWrapper.style.color = 'rgb(0,0,0)';
  initialPostImageStyle.src = 'LOGOS/postViews.png';
  initialPostImageStyle.style.height = '20px';
  initialPostImageStyle.style.width = '20px';
  initialPostImageStyle.style.marginRight = '10px';
  initialSaveWrapper.style.borderTop = '2px solid rgb(255, 255, 255)';
  initialSaveWrapper.style.color = 'rgb(128,128,128)';
  initialSaveImageStyle.style.height = '22px';
  initialSaveImageStyle.src = 'LOGOS/greysaveicon.png';
}

function openInitialSave(){
  initialSaveWrapper.style.borderTop = '2px solid rgb(17, 16, 16)';
  initialSaveWrapper.style.color = 'rgb(0,0,0)';
  initialSaveImageStyle.style.height = '23px';
  initialSaveImageStyle.src = 'LOGOS/yesSave.png';
  initialMyPostWrapper.style.borderTop = '2px solid rgb(255, 255, 255)';
  initialMyPostWrapper.style.color = 'rgb(128,128,128)';
  initialPostImageStyle.src = 'LOGOS/greypostviews.png';
  initialPostImageStyle.style.height = '28px';
  initialPostImageStyle.style.width = '28px';
  initialPostImageStyle.style.marginRight = '7px';
}


function openFinalPost(){
  finalPostWrapper.style.borderTop = '2px solid rgb(0, 0, 0)';
  finalPostWrapper.style.color = 'rgb(0,0,0)';
  finalReelsWrapper.style.borderTop = '2px solid rgb(255, 255, 255)';
  finalReelsWrapper.style.color = 'rgb(128,128,128)';
}

function openFinalReels(){
  finalReelsWrapper.style.borderTop = '2px solid rgb(0, 0, 0)';
  finalReelsWrapper.style.color = 'rgb(0,0,0)';
  finalPostWrapper.style.borderTop = '2px solid rgb(255, 255, 255)';
  finalPostWrapper.style.color = 'rgb(128,128,128)';
}

function showOwnPostContainer(){
  ownPostParentContainer.style.height = '100%';
  ownPostParentContainer.style.width = '100%';
  ownPostParentContainer.style.margin = '0px';
}

function hideOwnPostContainer(){
    ownPostParentContainer.style.height = '0px';
    ownPostParentContainer.style.width = '0px';
    ownPostParentContainer.style.margin = '-5000px 0px 0px 0px';
}

function showOwnReelsContainer(){
    ownReelsParentContainer.style.height = '100%';
    ownReelsParentContainer.style.width = '100%';
    ownReelsParentContainer.style.margin = '0px';
  }
  
  function hideOwnReelsContainer(){
      ownReelsParentContainer.style.height = '0px';
      ownReelsParentContainer.style.width = '0px';
      ownReelsParentContainer.style.margin = '-5000px 0px 0px 0px';
  }


function showSavedPostContainer(){
    savedPostParentContainer.style.height = '100%';
    savedPostParentContainer.style.width = '100%';
    savedPostParentContainer.style.margin = '0px';
  }
  
  function hideSavedPostContainer(){
      savedPostParentContainer.style.height = '0px';
      savedPostParentContainer.style.width = '0px';
      savedPostParentContainer.style.margin = '-5000px 0px 0px 0px';
  }

  function showSavedReelsContainer(){
    savedReelsParentContainer.style.height = '100%';
    savedReelsParentContainer.style.width = '100%';
    savedReelsParentContainer.style.margin = '0px';
  }
  
  function hideSavedReelsContainer(){
      savedReelsParentContainer.style.height = '0px';
      savedReelsParentContainer.style.width = '0px';
      savedReelsParentContainer.style.margin = '-5000px 0px 0px 0px';
  }





