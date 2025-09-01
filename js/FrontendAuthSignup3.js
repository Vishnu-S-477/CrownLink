const phoneNumberField = document.querySelector('.inputFieldPhoneNumber');

const emailIdField = document.querySelector('.inputFieldEmailId');

const dobField = document.querySelector('.inputFieldDOB');

const phoneNumberErrorDisplay = document.querySelector('.phoneNumberErrorDisplay');

const emailIdErrorDisplay = document.querySelector('.emailIdErrorDisplay');

const dobErrorDisplay = document.querySelector('.dobErrorDisplay');

const previousButton = document.querySelector('.prevButton');

const nextButton = document.querySelector('.nextButton');

async function phoneNumberValidate(){
    if(phoneNumberField.value == ''){
        phoneNumberField.classList.remove('alertSuccessInputField');
        phoneNumberField.classList.add('alertErrorInputField');
        phoneNumberErrorDisplay.classList.remove('successInputStyle');
        phoneNumberErrorDisplay.classList.add('errorInputStyle');
        phoneNumberErrorDisplay.innerHTML = 'Enter The Phone Number';
        return 'noMobileNumber';
    }
    else{
       
        if(!(phoneNumberField.value.length === 10)){
            phoneNumberField.classList.remove('alertSuccessInputField');
            phoneNumberField.classList.add('alertErrorInputField');
            phoneNumberErrorDisplay.classList.remove('successInputStyle');
            phoneNumberErrorDisplay.classList.add('errorInputStyle');
            phoneNumberErrorDisplay.innerHTML = 'Phone No Must Be 10 Numbers';
            return 'invalidMobileNumber';
        }
        else{
            let serResponse =await phoneNumberDuplicate();
            if(serResponse == 'mobileNumberExist'){
                phoneNumberField.classList.remove('alertSuccessInputField');
                phoneNumberField.classList.add('alertErrorInputField');
                phoneNumberErrorDisplay.classList.remove('successInputStyle');
                phoneNumberErrorDisplay.classList.add('errorInputStyle');
                phoneNumberErrorDisplay.innerHTML = 'Mobile Number Already Exist';
                return serResponse;
            }
            else if(serResponse == 'mobileNumberNotExist'){
                phoneNumberField.classList.add('alertSuccessInputField');
                phoneNumberField.classList.remove('alertErrorInputField');
                phoneNumberErrorDisplay.classList.add('successInputStyle');
                phoneNumberErrorDisplay.classList.remove('errorInputStyle');
                phoneNumberErrorDisplay.innerHTML = 'validated';
                return serResponse;
            }
        }
       
    }
}


 async function phoneNumberDuplicate(){
 const data = {
    'mobileNumber' : phoneNumberField.value
 };
 
const rawServerResponse =  await fetch('../BackendAuthentication/SignupValidation.php',{
    method:'POST',
    header:{'Content-Type':'application/json'},
    body:JSON.stringify(data)
 })

 let serverResponse = await  rawServerResponse.text();

 return serverResponse;

}


 async function emailIdValidate(){
    let emailId = emailIdField.value;
    let emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
    if(emailId == ''){
        emailIdField.classList.remove('alertSuccessInputField');
        emailIdField.classList.add('alertErrorInputField');
        emailIdErrorDisplay.classList.remove('successInputStyle');
        emailIdErrorDisplay.classList.add('errorInputStyle');
        emailIdErrorDisplay.innerHTML = 'Enter Email Id';
        return 'emailIdNotFound';
    }
    else{
        if(!(emailPattern.test(emailId))){
            emailIdField.classList.remove('alertSuccessInputField');
            emailIdField.classList.add('alertErrorInputField');
            emailIdErrorDisplay.classList.remove('successInputStyle');
            emailIdErrorDisplay.classList.add('errorInputStyle');
            emailIdErrorDisplay.innerHTML = 'Enter Valid Email Id';
            return 'invalidEmailIdFormat';
        }
        else{
            const serverResponse = await emailIdDuplicate();

            if(serverResponse == 'emailIdExist'){
                emailIdField.classList.remove('alertSuccessInputField');
                emailIdField.classList.add('alertErrorInputField');
                emailIdErrorDisplay.classList.remove('successInputStyle');
                emailIdErrorDisplay.classList.add('errorInputStyle');
                emailIdErrorDisplay.innerHTML = 'EmailId Already Exist';
                return serverResponse;
            }
            else if(serverResponse == 'emailIdNotExist'){        
                emailIdField.classList.remove('alertErrorInputField');
                emailIdField.classList.add('alertSuccessInputField');             
                emailIdErrorDisplay.classList.remove('errorInputStyle');
                emailIdErrorDisplay.classList.add('successInputStyle');
                emailIdErrorDisplay.innerHTML = 'EmailId Validated';
                return serverResponse;
            }
        }
    }
 } 

 async function emailIdDuplicate(){
    const data = {
        'emailId' : emailIdField.value
    }

  const rawServerData =  await fetch('../BackendAuthentication/SignupValidation.php',{
    method:'POST',
    header:{'Content-Type':'application/json'},
    body:JSON.stringify(data)
   });

   const finalServerData = await rawServerData.text();

   return finalServerData;
 }


 function dobValidity(){
    const dob = dobField.value;
    const dobYear = Number(dob.split('-')[0]);
    const dateObject = new Date();
    const thisYear = Number(dateObject.getFullYear());

    if(dob == ''){
        dobField.classList.remove('alertSuccessInputField');
        dobField.classList.add('alertErrorInputField');
        dobErrorDisplay.classList.remove('successInputStyle');
        dobErrorDisplay.classList.add('errorInputStyle');
        dobErrorDisplay.innerHTML = 'Enter Birth Date';
        return false;
    }

    if(!((thisYear - dobYear) > 5)){
        dobField.classList.remove('alertSuccessInputField');
        dobField.classList.add('alertErrorInputField');
        dobErrorDisplay.classList.remove('successInputStyle');
        dobErrorDisplay.classList.add('errorInputStyle');
        dobErrorDisplay.innerHTML = 'age should be above 5 years';
        return false;
    }
    else if(!((thisYear - dobYear) < 100)){
     
        dobField.classList.remove('alertSuccessInputField');
        dobField.classList.add('alertErrorInputField');
        dobErrorDisplay.classList.remove('successInputStyle');
        dobErrorDisplay.classList.add('errorInputStyle');
        dobErrorDisplay.innerHTML = 'age should be below 100 years';
        return false;
    }
    else{
        dobField.classList.add('alertSuccessInputField');
        dobField.classList.remove('alertErrorInputField');
        dobErrorDisplay.classList.add('successInputStyle');
        dobErrorDisplay.classList.remove('errorInputStyle');
        dobErrorDisplay.innerHTML = 'Validated';
        return true;
    }
 }



let time = 0;
function timer(variable){
clearTimeout(time);
time = setTimeout(function(){
    variable();
},200);
}

phoneNumberField.addEventListener('input',function(){
    timer(phoneNumberValidate);
});

emailIdField.addEventListener('input',function(){
    timer(emailIdValidate);
});

dobField.addEventListener('input',function(){
    timer(dobValidity);
});

previousButton.addEventListener('click',function(){
    window.location.href="../FrontendAuthentication/Signup2.php";
});

nextButton.addEventListener('click',async function(){

    let error = 0;
    const phoneNumberServerResponse = await phoneNumberValidate();
    const emailIdServerResponse = await emailIdValidate();
    if((phoneNumberServerResponse == 'noMobileNumber') || (phoneNumberServerResponse == 'invalidMobileNumber') || (phoneNumberServerResponse == 'mobileNumberExist')){
      error++;
    }

    if((emailIdServerResponse == 'emailIdNotFound') || (emailIdServerResponse == 'invalidEmailIdFormat') || (emailIdServerResponse == 'emailIdExist')){
        error++;
    }

    if(!(dobValidity())){
        error++;
    }

    if(error == 0){
        sessionStorage();
    }
});

async function sessionStorage(){
    let data = {
        'mobileNumber':phoneNumberField.value,
        'emailId':emailIdField.value,
        'dob':dobField.value
    }

  let rawServerResponse =  await fetch('../BackendPreSignup/SessionSignup3.php',{
        method:'POST',
        header:{'Content-Type':'application/json'},
        body:JSON.stringify(data)
    });

    let serverResponse = await rawServerResponse.json();

    if(serverResponse['status'] == '200'){
        window.location.href="../FrontendAuthentication/Signup4.php";
    }
    else if(serverResponse['status'] == '400'){
        alert("Something Went Wrong");
    }

}


