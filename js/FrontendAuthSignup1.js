const firstNameField = document.querySelector('.fnameInputField');
const lastNameField = document.querySelector('.lnameInputField');
const userIdField = document.querySelector('.userIdInputField');

const firstNameErrorDisplay = document.querySelector('.firstNameErrorDisplay');
const lastNameErrorDisplay = document.querySelector('.lastNameErrorDisplay');
const userIdErrorDisplay = document.querySelector('.userIdErrorDisplay');

const loginButton = document.querySelector('.loginText');

const nextButton = document.querySelector('.nextButton');

firstNameField.addEventListener('input',function(){
    timerSet(firstNameValidity);
});

lastNameField.addEventListener('input',function(){
    timerSet(lastNameValidity);
});

userIdField.addEventListener('input',function(){
    timerSet(userIdValidity);
});

loginButton.addEventListener('click',()=>{
    window.location.href = "../FrontendAuthentication/Login.php";
});

let clear ;
function timerSet(variable){
clearTimeout(clear);
clear = setTimeout(function(){
   variable();
},500);
}

function firstNameValidity(){
    const inputFieldValue = firstNameField.value;
    if(inputFieldValue == ''){
        firstNameField.classList.remove('alertSuccessInputField');
        firstNameField.classList.add('alertErrorInputField');
        firstNameErrorDisplay.classList.remove('successInputStyle');
        firstNameErrorDisplay.classList.add('errorInputStyle');
        firstNameErrorDisplay.innerHTML = 'Enter First Name';
        return false;
    }
    else{
        firstNameField.classList.remove('alertErrorInputField');
        firstNameField.classList.add('alertSuccessInputField');
        firstNameErrorDisplay.classList.remove('errorInputStyle');
        firstNameErrorDisplay.classList.add('successInputStyle');
        firstNameErrorDisplay.innerHTML = 'Validated';
        return true;
    }
}

function lastNameValidity(){
    const inputFieldValue = lastNameField.value;
    if(inputFieldValue == ''){
        lastNameField.classList.remove('alertSuccessInputField');
        lastNameField.classList.add('alertErrorInputField');
        lastNameErrorDisplay.classList.remove('successInputStyle');
        lastNameErrorDisplay.classList.add('errorInputStyle');
        lastNameErrorDisplay.innerHTML = 'Enter Last Name';
        return false;
    }
    else{
        lastNameField.classList.remove('alertErrorInputField');
       lastNameField.classList.add('alertSuccessInputField');
       lastNameErrorDisplay.classList.remove('errorInputStyle');
       lastNameErrorDisplay.classList.add('successInputStyle');
       lastNameErrorDisplay.innerHTML = 'Validated';
       return true;
}
}

async function userIdValidity(){
    const inputFieldValue = userIdField.value;
    if(inputFieldValue == ''){
        userIdField.classList.remove('alertSuccessInputField');
        userIdField.classList.add('alertErrorInputField');
        userIdErrorDisplay.classList.remove('successInputStyle');
        userIdErrorDisplay.classList.add('errorInputStyle');
        userIdErrorDisplay.innerHTML = 'Enter userId';
        return 'fieldEmpty';
    }
    else{

        if(!((inputFieldValue.length)>= 5 && (inputFieldValue.length)<= 9)){
       
            userIdField.classList.remove('alertSuccessInputField');
            userIdField.classList.add('alertErrorInputField');
            userIdErrorDisplay.classList.remove('successInputStyle');
            userIdErrorDisplay.classList.add('errorInputStyle');
            userIdErrorDisplay.innerHTML = 'userId must between 5 to 9 letters';
            return 'invalid length';
        }
        else{
            let serverResponse = '';
            serverResponse =  await userIdDuplicateValidate();
      
           if(serverResponse == 'userIdNotExist'){
              userIdField.classList.remove('alertErrorInputField');
              userIdField.classList.add('alertSuccessInputField');
              userIdErrorDisplay.classList.remove('errorInputStyle');
              userIdErrorDisplay.classList.add('successInputStyle');
              userIdErrorDisplay.innerHTML = 'Valid userId';
              return serverResponse;
           }
           else if(serverResponse == 'userIdExist'){
              userIdField.classList.remove('alertSuccessInputField');
              userIdField.classList.add('alertErrorInputField');
              userIdErrorDisplay.classList.remove('successInputStyle');
              userIdErrorDisplay.classList.add('errorInputStyle');
              userIdErrorDisplay.innerHTML = 'userId Already Exist';
              return serverResponse;
           }
        }

      

    
       
      
}
}

async function userIdDuplicateValidate(){
  data = {
    'userId' : userIdField.value,
  };

 let rawResponse =  await fetch('../BackendAuthentication/SignupValidation.php',{
    method:'POST',
    header:{'Content-Type':'application/json'},
    body:JSON.stringify(data)
  })

  let response = await rawResponse.text();

  return response;

}

























nextButton.addEventListener('click',async function(){

    let error = 0;

    if(!(firstNameValidity())){
        error++;
    }
    if(!(lastNameValidity())){
        error++;
    }
   

   async function useridCheck(){
  const result =  await userIdValidity();

  if(result == 'invalid length' || result == 'userIdExist' || result == 'fieldEmpty'){
    error++;
  }
   }

   await useridCheck();

   if(error == 0){
    storeSession();
   }


});

async function  storeSession(){
    data = {
        'firstName':firstNameField.value,
        'lastName':lastNameField.value,
        'userId':userIdField.value
    }

    
   
   let rawResponse =  await fetch('../BackendPreSignup/SessionSignup1.php',{
        method:'POST',
        header:{'Content-Type':'application/json'},
        body:JSON.stringify(data)
    })

    let serverResponse = await rawResponse.json();
    if(serverResponse['status'] == '200'){
        window.location.href = 'Signup2.php';
    }
    else if(serverResponse['status'] = '400'){
        alert("Something Went Wrong");
    }
}





