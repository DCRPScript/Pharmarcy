document.addEventListener("DOMContentLoaded", function(){
    const form = document.querySelector(".form-container");

    form.style.opacity = "0";
    form.style.transform = "translateY(40px)";

    setTimeout(()=>{
        form.style.transition = "all 0.6s ease";
        form.style.opacity = "1";
        form.style.transform = "translateY(0)";
    }, 200);
});
