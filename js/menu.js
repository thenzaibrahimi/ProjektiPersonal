document.addEventListener("DOMContentLoaded",function(){

let button=document.getElementById("mobile-menu");
let menu=document.querySelector(".navigation");

button.addEventListener("click",function(){

menu.classList.toggle("active");

});

});