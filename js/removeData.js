class RemoveData{
    #contentType = null;
    #userId = null;
    #contentId = null;
    element = null;
    parentElement = null;
    #bgmId = null;
    #headParent = null;

    getElementData(e){
        this.element = e.target;
        this.#contentType = this.element.dataset.contentType;
        this.#userId = userClass.getUserId();
        this.#contentId = this.element.dataset.contentId;
        confirmDeleteObject.preDeleteRequest('noBgm');
    }

    getParentElement(){
        this.parentElement = this.element.closest('.optionToRemoveParent');
        this.#headParent = this.parentElement.closest('.childBox');
    }

    getBgmElement(){
        if(this.#contentType != 'reel'){
            let bgmElement = this.parentElement.querySelector('.addRemoveBgmOption');
            this.#bgmId = (bgmElement.dataset.bgmStatus == 'yes')?bgmElement.dataset.bgmId:'';
        }
    }
    
    async serverRequest(){
        let formData = new FormData();
        formData.append('contentType',this.#contentType);
        formData.append('contentId',this.#contentId);
        formData.append('bgmId',this.#bgmId);
        formData.append('userId',userClass.getUserId());

        let serverResponse = await fetch('../ADD_BGM_PHP/deleteFile.php',{
            method:'POST',
            body:formData
        });

        let standardData = await serverResponse.text();
        if(standardData.trim() == 'Bad_Request'){
            window.location.href="../FrontendAuthentication/Login.php";
            return;
        }
        (standardData == 'success')?this.#headParent.remove():console.log('error in Remove Post');
    }

    
        
    }






   

  
    