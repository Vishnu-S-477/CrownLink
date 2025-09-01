const inputField = document.querySelector('.inputField');
const inputErrorField = document.querySelector('.inputErrorDisplay');
const passwordField = document.querySelector('.passwordField');
const passwordError = document.querySelector('.passwordErrorDisplay')
const loginButton = document.querySelector('.loginButton');
const signupButton = document.querySelector('.signupText');


let time;

let inputType = '';

function timer(fname){
clearTimeout(time);
time = setTimeout(function(){
fname();
},200);
}

inputField.addEventListener('input',function(){
    timer(inputValidate);
});

passwordField.addEventListener('input',function(){
    timer(passwordValidate);
});

async function inputValidate(){
    if(inputField.value == ''){
        inputField.classList.remove('alertSuccessInputField');
        inputField.classList.add('alertErrorInputField');
        inputErrorField.classList.remove('successInputStyle');
        inputErrorField.classList.add('errorInputStyle');
        inputErrorField.innerHTML = 'Enter userId,emailId,mobileNumber';
        return 'fieldEmpty'
    }
    else{
        let regexFormat = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;

        if(regexFormat.test(inputField.value)){
           let result = await inputEvaluate(inputField.value,'emailId');
           inputType = 'emailId';
           if(result == 'emailIdExist'){
            inputField.classList.remove('alertErrorInputField');
            inputField.classList.add('alertSuccessInputField');
            inputErrorField.classList.remove('errorInputStyle');
            inputErrorField.classList.add('successInputStyle');
            inputErrorField.innerHTML = 'Valid emailId';
           }
           else if(result == 'emailIdNotExist'){
            inputField.classList.remove('alertSuccessInputField');
            inputField.classList.add('alertErrorInputField');
            inputErrorField.classList.remove('successInputStyle');
            inputErrorField.classList.add('errorInputStyle');
            inputErrorField.innerHTML = 'invalid emailId';
           }
           return result;

        }
        else{
            if(inputField.value.length == 10){
                inputType = 'mobileNumber';
                let result = await inputEvaluate(inputField.value,'mobileNumber');
                if(result == 'mobileNumberExist'){
                    inputField.classList.remove('alertErrorInputField');
                    inputField.classList.add('alertSuccessInputField');
                    inputErrorField.classList.remove('errorInputStyle');
                    inputErrorField.classList.add('successInputStyle');
                    inputErrorField.innerHTML = 'Valid mobile Number';
                   }
                   else if(result == 'mobileNumberNotExist'){
                    inputField.classList.remove('alertSuccessInputField');
                    inputField.classList.add('alertErrorInputField');
                    inputErrorField.classList.remove('successInputStyle');
                    inputErrorField.classList.add('errorInputStyle');
                    inputErrorField.innerHTML = 'invalid mobile Number';
                   }
                return result;
            }
            else{
                let result = await inputEvaluate(inputField.value,'userId');
                inputType = 'userId';
                if(result == 'userIdExist'){
                    inputField.classList.remove('alertErrorInputField');
                    inputField.classList.add('alertSuccessInputField');
                    inputErrorField.classList.remove('errorInputStyle');
                    inputErrorField.classList.add('successInputStyle');
                    inputErrorField.innerHTML = 'Valid userId';
                   }
                   else if(result == 'userIdNotExist'){
                    inputField.classList.remove('alertSuccessInputField');
                    inputField.classList.add('alertErrorInputField');
                    inputErrorField.classList.remove('successInputStyle');
                    inputErrorField.classList.add('errorInputStyle');
                    inputErrorField.innerHTML = 'invalid userId';
                   }
                return result;
            }
        }
    }
}

async function inputEvaluate(input,type){

let data = {
    [type]:input
};

   let rawServerResponse =  await fetch('../BackendAuthentication/SignupValidation.php',{
    method:'POST',
    header:{'Content-Type':'application/json'},
    body:JSON.stringify(data)
   });

   let serverResponse = await rawServerResponse.text();

   return serverResponse;
   
}


function passwordValidate(){
    if(passwordField.value == ''){
        passwordField.classList.remove('alertSuccessInputField');
        passwordField.classList.add('alertErrorInputField');
        passwordError.classList.remove('successInputStyle');
        passwordError.classList.add('errorInputStyle');
        passwordError.innerHTML = 'Enter Password';
        return false;
    }
    else{
        passwordField.classList.remove('alertErrorInputField');
        passwordField.classList.add('alertSuccessInputField');
        passwordError.classList.remove('errorInputStyle');
        passwordError.classList.add('successInputStyle');
        passwordError.innerHTML = '';
        return true;
    }
}

function wrongPassword(){
    passwordField.classList.remove('alertSuccessInputField');
    passwordField.classList.add('alertErrorInputField');
    passwordError.classList.remove('successInputStyle');
    passwordError.classList.add('errorInputStyle');
    passwordError.innerHTML = 'Password Invalid';
}






loginButton.addEventListener('click', async function(){
 let error = 0;

 if((inputValidate() == 'emailIdNotExist') || (inputValidate() == 'mobileNumberNotExist') || (inputValidate() == 'userIdNotExist')){
    error++;
 }

 if(!(passwordValidate())){
    error++
 }

 if(error == 0){
    proceedLogin();
 }
});

async function proceedLogin(){
    loginButton.disabled = true;
    let data = {
        'identifier':inputField.value,
        'password':passwordField.value
    }
let rawServerResponse = await fetch('../BackendAuthentication/Login.php',{
    method:'POST',
    header:{'Content-Type':'application/json'},
    body:JSON.stringify(data)
 })

 let serverResponse = await rawServerResponse.json();

 if(serverResponse['status'] == '200'){
    window.location.href='../BackendAuthentication/Login.php';
 }
 else{
    alert("Server Respond as 400");
 }


}

signupButton.addEventListener('click',function(){
    window.location.href="../FrontendAuthentication/Signup1.php";
});