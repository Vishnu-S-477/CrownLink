let commentParentContainer = document.querySelector('.commentWrapperContainer');
let closeCommentButton = document.querySelector('.closeCommentButton');
let sendButton = document.querySelector('.commentsendIconStyle');
let commentInputField = document.querySelector('.commentinputElement');
let baseAddContainer = commentParentContainer.querySelector('.commentMainContainer');
class commentClass{
    #commentId = null;
    #commentType = null;

    
    constructor(){
        this.addEvents();
    }

    getCommentData(e){
        this.#commentId = e.target.dataset.commentId;
        this.#commentType = e.target.dataset.commentType;
        this.getComments();
    }
    addEvents(){
    closeCommentButton.addEventListener('click',()=>{
        commentInputField.value = '';
        commentParentContainer.style.margin = '0px 0px 0px -5000px';
        baseAddContainer.innerHTML = '';
    });
    sendButton.addEventListener('click',()=>{
        if(commentInputField.value.length == 0){
            alert('please Enter Your Comment');
            return;
        }
        else{
            this.sendMessage(commentInputField.value);
            commentInputField.value = '';
        }
    });

   

    baseAddContainer.addEventListener('click',(e)=>{
        if(e.target.classList.contains('commentdeleteIconStyle')){
            this.removeComment(e);
            return;
        }
    });

    }

    showCommentContainer(){
        commentParentContainer.style.margin = '0px';
    }

    async sendMessage(message){
        let formReference = new FormData();
        formReference.append('commentType',this.#commentType);
        formReference.append('commentId',this.#commentId);
        formReference.append('message',message);
        formReference.append('userId',userClass.getUserId());
        let serverResponse =   await fetch('../BackendCommentReceiver/receiveComment.php',{
            method:'POST',
            body:formReference
        });
        let serverData = await serverResponse.text();
        if(serverData.trim() == 'Bad_Request'){
            window.location.href="../FrontendAuthentication/Login.php";
            return;
        }
        let standardData = JSON.parse(serverData);
        baseAddContainer.insertAdjacentHTML('afterbegin',standardData.deliveryContent);
        baseAddContainer.scrollTo(0,0);

        
    }

    async getComments(){
        let formReference = new FormData();
        formReference.append('commentType',this.#commentType);
        formReference.append('commentId',this.#commentId);
        formReference.append('userId',userClass.getUserId());
        let serverResponse =   await fetch('../BackendCommentGenerator/contentGenerate.php',{
            method:'POST',
            body:formReference
        });
        let serverData = await serverResponse.text();
        if(serverData.trim() == 'Bad_Request'){
            window.location.href="../FrontendAuthentication/Login.php";
            return;
        }
        let standardData = JSON.parse(serverData);
        baseAddContainer.insertAdjacentHTML('beforeend',standardData.deliveryContent);
    }

    async removeComment(e){
        let element = e.target;
        let type = e.target.dataset.contentType;
        let uniqueId = e.target.dataset.uniqueId;
        
        let formReference = new FormData();
        formReference.append('uniqueId',uniqueId);
        formReference.append('type',type);


        let serverResponse = await fetch('../BackendCommentReceiver/removeComment.php',{
            method:'POST',
            body:formReference
        });

        let standardData = await serverResponse.text();
        if(standardData.trim() == 'Bad_Request'){
            window.location.href="../FrontendAuthentication/Login.php";
            return;
        }
        if(!(standardData == 'Deleted Successflly')){
            alert('something went wrong');
            return;
        }
        let subParentContainer = e.target.closest('.commentuserContainer');
        console.log(subParentContainer);
        subParentContainer.remove();


    }
}