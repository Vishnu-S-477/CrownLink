class ClientData{
    #userName = null;
    #userId = null;

    constructor(userName,userId){
        this.#userName = userName;
        this.#userId =  userId;
    }

    getUserName(){
        return this.#userName;
    }

    getUserId(){
        return this.#userId;
    }

}

