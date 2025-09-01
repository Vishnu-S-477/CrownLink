
class Save{
    #operation = null;
    #ownerId = null;
    #bgmId = null;
    element = null;
    contentId = null;
    contentType = null;
    checkSave(receiver){
    this.element = receiver;
    this.contentType = this.element.dataset.itemType;
    this.contentId = this.element.dataset.itemId;
    this.#ownerId = this.element.dataset.ownerId;
    this.#bgmId = this.element.dataset.bgmId? this.element.dataset.bgmId:'nobgm';
    let condition =  this.element.dataset.condition;
    let flag = parseInt(condition);
    if(flag){
        this.element.dataset.condition = '0';
        this.element.src = 'LOGOS/homeNotSave.png';
        this.#operation = 'unSave';
        this.saveToDatabase();
       
    }
    else{
        this.element.dataset.condition = '1';
        this.element.src = 'LOGOS/homeSave.png';
        this.#operation = 'save';
        this.saveToDatabase();
    }
    }

   async saveToDatabase(){
    let formData = new FormData();
    formData.append('operation',this.#operation);
    formData.append('saveContentType',this.contentType);
    formData.append('contentId',this.contentId);
    formData.append('clientUserId',userClass.getUserId());
    formData.append('ownerId',this.#ownerId);
    formData.append('bgmId',this.#bgmId);
    let serverResponse = await fetch('../BackendSaveAPI/backendSave.php',{
        method:'POST',
        body:formData
    });

    let result = await serverResponse.text();
    if(result.trim() == 'Bad_Request'){
        window.location.href="../FrontendAuthentication/Login.php";
        return;
    }
    }
}