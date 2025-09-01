const noButton = document.querySelector('.noButton');
const yesButton = document.querySelector('.yesButton');
const deleteCard = document.querySelector('.deleteAlertParentBox');

class deleteWarning{
    deleteType = null;

    constructor(){
        this.events();
    }

   
    events(){
        noButton.addEventListener('click',()=>{
            deleteCard.style.margin = '-5555px 0px 0px 0px';
        });
        yesButton.addEventListener('click',()=>{
            deleteCard.style.margin = '-5555px 0px 0px 0px';
            this.performDeleteRequest();
        });
    }



    preDeleteRequest(type){
        this.deleteType = type;
        deleteCard.style.margin = '0px';
    }

    performDeleteRequest(){
        if(this.deleteType == 'bgm'){
            removeAddBgmObject.confirmDelete();
        }
        else{
            removeDataObject.getParentElement();
            removeDataObject.getBgmElement();
            removeDataObject.serverRequest();
        }
    }

    
}