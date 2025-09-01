const hamburgerButton = document.querySelector('.hamburgerContainer');

const sideBarContainer = document.querySelector('.sideBarContainer');





hamburgerButton.addEventListener('click',function(){

    const originalSideBarPosition = getComputedStyle(sideBarContainer).left;
    if(originalSideBarPosition == '-200px'){
        sideBarContainer.style.left = '0px';
    }
    else{
        sideBarContainer.style.left = '-200px';
    }
});