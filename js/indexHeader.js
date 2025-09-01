/*
const searchInputContainer = document.querySelector('.searchInputContainer');
const inputField = document.querySelector('.inputFieldStyle');
const searchButton = document.querySelector('.searchBarStyle');

searchButton.addEventListener('click',function(){
    let presentInputFieldStyle = getComputedStyle(inputField).display;

    if(presentInputFieldStyle == 'none'){
        searchInputContainer.style.width = '90%';
        searchInputContainer.style.height = '35px';
        searchInputContainer.style.borderRadius = '25px';
        searchInputContainer.style.padding = '0px 0px 0px 10px';
        searchButton.style.width = '10%';
        inputField.style.display = 'block';
        searchButton.addEventListener('click',function(){
        alert("worked Once");
       },{once:true});
    }
    else{
        searchInputContainer.style.width = '30px';
        searchInputContainer.style.height = '30px';
        searchInputContainer.style.borderRadius = '50%';
         searchInputContainer.style.padding = '0px';
        inputField.style.display = 'none';
        searchButton.style.width = '100%';
    }
});

*/