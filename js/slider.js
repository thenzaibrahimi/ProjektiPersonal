document.addEventListener("DOMContentLoaded", function(){

let slides=document.querySelectorAll(".slide");
let index=0;

function slider(){

slides.forEach(
slide=>slide.style.display="none"
);

index++;

if(index>slides.length){
index=1;
}

slides[index-1].style.display="block";

setTimeout(slider,4000);

}

slider();

});