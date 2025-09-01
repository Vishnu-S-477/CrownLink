class Logout{


   async logout(){
        let formRefer = new FormData();
        formRefer.append('Logout','logout');
   let serverResponse = await fetch('../LOGOUT/logout.php',{
    method:'POST',
    body:formRefer
   });

   let serverData = await serverResponse.text();

   if(serverData.trim() == 'Logout'){
    window.location.href="../WELCOME/index.html";
    return;
   }
    }
}