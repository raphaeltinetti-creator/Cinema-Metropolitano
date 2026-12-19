let estudante = document.getElementById("aviso")
let checar = document.getElementById("caixaCheck")

checar.addEventListener('change',()=>{
    estudante.classList.add('hide')
    if(checar.checked){
        estudante.classList.remove('hide')
    }

})
if (window.history.replaceState) {
    window.history.replaceState(null, null, window.location.href);
}
