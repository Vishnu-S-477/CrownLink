class RemoveAddBgm{
 element = null;
 #contentType = null;
 #contentId = null;
 #bgmStatus = null;
 #operationType = null;
 #parentElement = null;
 #fileObject = null;
 #bgmId = null;
 #hiddenInput = null;
     constructor(){
       this.#hiddenInput =  document.querySelector('.addRemoveBgm');
       this.addEvents();
     }

    getElementData(e){
        this.element = e.target;
        this.#contentType = this.element.dataset.contentType;
        this.#contentId = this.element.dataset.contentId;
        this.#bgmStatus = this.element.dataset.bgmStatus;
        this.#bgmId = this.element.dataset.bgmId;
        this.getParentElement();
        this.decideAddRemove();
    }

    getParentElement(){
        this.#parentElement = this.element.closest('.optionToRemoveParent');
    }

    addEvents(){
        this.#hiddenInput.addEventListener('change',()=>{
            this.#fileObject = this.#hiddenInput.files[0];
            this.#hiddenInput.value = '';
            if(this.#fileObject.type.split('/')[0] == 'audio'){
                if(this.removeFailedData()){
                    this.element.dataset.bgmStatus = 'yes';
                    this.#parentElement.querySelector('.addRemoveBgmOption').innerHTML = 'Remove BGM';
                }
            }
            else{
                alert('Upload Only Mp3 Format Data');
                return;
            }
           
        });
    }


    decideAddRemove(){
       
        if(this.#bgmStatus == 'no'){
        this.#operationType = 'add';
        this.#hiddenInput.click();
        }
        else{
            confirmDeleteObject.preDeleteRequest('bgm');
        }
    }
    // delete operation will be done by the card
    confirmDelete(){
        this.#operationType = 'remove';
        if(this.addServerRequest()){
            this.element.dataset.bgmStatus = 'no';
            this.#parentElement.querySelector('.addRemoveBgmOption').innerHTML = 'Add BGM';
           }
    }

    async removeFailedData(){
        let formDataReference = new FormData();
        formDataReference.append('destroy','destroy');
            let serverResponse = await fetch('../ADD_BGM_PHP/preUploadDestroy.php',{
                method:'POST',
                body:formDataReference
            });
         let standardData = await serverResponse.text();
         if(standardData == 'success destroy'){
            this.addServerRequest();
         }

    }

    async addServerRequest(){
        let formDataReference = new FormData();
        formDataReference.append('contentType',this.#contentType);
        formDataReference.append('contentId',this.#contentId);
        formDataReference.append('data',(this.#bgmStatus == 'no')?this.#fileObject:'');
        formDataReference.append('extension',(this.#bgmStatus == 'no')?(this.#fileObject.type).split('/')[1]:'');
        formDataReference.append('userId',userClass.getUserId());
        formDataReference.append('operationType',this.#operationType);
        formDataReference.append('bgmId',(this.#bgmStatus == 'no')?'':this.#bgmId);

      let serverResponse =   await fetch('../ADD_BGM_PHP/uploadBgm.php',{
            method:'POST',
            body:formDataReference
        });

        let standardData = await serverResponse.text();

        if(standardData.trim() == 'Bad_Request'){
            window.location.href="../FrontendAuthentication/Login.php";
            return;
        }

        if(this.#operationType == 'add'){
            if(standardData != 'error'){
                this.element.dataset.bgmId = standardData;
            }
        }
    }
}