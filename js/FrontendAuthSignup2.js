const passwordField1 = document.querySelector('.inputFieldPassword1');

const passwordField2 = document.querySelector('.inputFieldPassword2');

const errorField1 = document.querySelector('.firstNameErrorDisplay');

const errorField2 = document.querySelector('.lastNameErrorDisplay');

const previousButton = document.querySelector('.prevButton');

const nextButton = document.querySelector('.nextButton');

passwordField1.addEventListener('input',function(){
    timer(passwordField1Validation);
});

passwordField2.addEventListener('input',function(){
    timer(passwordField2Validation);
});

let time = 0;

function timer(variable){
clearTimeout(time);
time = setTimeout(function(){
    variable();
},300);
}

function passwordField1Validation(){
    let data = passwordField1.value;

    if(data == ''){
        passwordField1.classList.remove('alertSuccessInputField');
        passwordField1.classList.add('alertErrorInputField');
        errorField1.classList.remove('successInputStyle');
        errorField1.classList.add('errorInputStyle');
        errorField1.innerHTML = 'Please Enter Password';
        return false;
    }

    if(!((data.length) >= 5 && (data.length) <= 15)){
        passwordField1.classList.remove('alertSuccessInputField');
        passwordField1.classList.add('alertErrorInputField');
        errorField1.classList.remove('successInputStyle');
        errorField1.classList.add('errorInputStyle');
        errorField1.innerHTML = 'Password Must Be 5 to 15 letters';
        return false;
    }
    else{
        passwordField1.classList.remove('alertErrorInputField');
        passwordField1.classList.add('alertSuccessInputField');
        errorField1.classList.remove('errorInputStyle');
        errorField1.classList.add('successInputStyle');
        errorField1.innerHTML = 'Validated';
        return true;
    }
}

function passwordField2Validation(){
    let password1 = passwordField1.value;
    let password2 = passwordField2.value;

   if(password2 == ''){
    passwordField2.classList.remove('alertSuccessInputField');
    passwordField2.classList.add('alertErrorInputField');
    errorField2.classList.remove('successInputStyle');
    errorField2.classList.add('errorInputStyle');
    errorField2.innerHTML = 'Please Enter Confirm Password';
    return false;
   }
   else if(password2 != ''){
    if((password1 != password2)){
        passwordField2.classList.remove('alertSuccessInputField');
        passwordField2.classList.add('alertErrorInputField');
        errorField2.classList.remove('successInputStyle');
        errorField2.classList.add('errorInputStyle');
        errorField2.innerHTML = 'Password Mismatch';
        return false;
      }
      else{
        passwordField2.classList.remove('alertErrorInputField');
        passwordField2.classList.add('alertSuccessInputField');
        errorField2.classList.remove('errorInputStyle');
        errorField2.classList.add('successInputStyle');
        errorField2.innerHTML = 'Password Match';
        return true;
      }
   }
}

  previousButton.addEventListener('click',function(){
    window.location.href="../FrontendAuthentication/Signup1.php";
  });

  
   nextButton.addEventListener('click',function(){
    let error = 0;

    if(!(passwordField1Validation())){
        error++;
    }
    if(!(passwordField2Validation())){
        error++;
    }

    if(error == 0){
        sessionStorage();
    }
});

async function sessionStorage(){
    let data = {
        'firstPassword':passwordField1.value,
        'lastPassword':passwordField2.value
    }
 let rawServerResponse =  await fetch('../BackendPreSignup/SessionSignup2.php',{
        method:'POST',
        header:{'Content-Type':'application/json'},
        body:JSON.stringify(data)
    });
 let serverResponse = await rawServerResponse.json();
 if(serverResponse['status'] == '200'){
    window.location.href="../FrontendAuthentication/Signup3.php";
 }
 else if(serverResponse['status'] == '400'){
    alert("Something Went Wrong");
 }
}