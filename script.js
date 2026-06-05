window.addEventListener("load",()=>{

    const toast = document.createElement("div");

    toast.classList.add("toast-box");

    toast.innerText = "Welcome to TaskFlow 🚀";

    document.body.appendChild(toast);

    setTimeout(()=>{
        toast.classList.add("show");
    },100);

    setTimeout(()=>{
        toast.remove();
    },3000);

});