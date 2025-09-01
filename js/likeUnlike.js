class LikeToggle{
    #actionId = null;
    #actionArea = null;
    #action = null;
    #type = null;
    likeTest(element){
       
        this.#actionId = element.dataset.actionId; // reelsId or PostId or postCollectionId
        this.#type = element.dataset.type;  // reel post postCollection
        let likeCondition = parseInt(element.dataset.likeCondition); // 0 or 1
        let parentElement = element.parentElement;
        let actualCount = parentElement.querySelector('.likeCountStyle');
        let totalLike = parseInt(actualCount.innerHTML);
        if(likeCondition){
            element.src = 'LOGOS/homeNotLike.png';
            actualCount.innerHTML = totalLike-1;
            element.dataset.likeCondition ='0';
            this.#action = 'remove';
        }
        else{
            element.dataset.likeCondition = '1';
            actualCount.innerHTML = totalLike+1;
            element.src = 'LOGOS/homeLike.png';
            this.#action = 'add';
        }
        this.updateDatabase();
    }

   async updateDatabase(){
    let formObject = new FormData();
    formObject.append('actionId',this.#actionId);
    formObject.append('clientUserId',userClass.getUserId());
    formObject.append('action',this.#action);
    formObject.append('type',this.#type);

   let serverResponse =  await fetch('../likeToggleUpdateDatabase.php',{
        method:'POST',
        body:formObject
    });

    let result = await serverResponse.text();

    if(result.trim() == 'Bad_Request'){
        window.location.href="../FrontendAuthentication/Login.php";
        return;
    }
    }
}