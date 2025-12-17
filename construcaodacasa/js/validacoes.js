document.addEventListener("DOMContentLoaded",function(){
    const fomr = document.getElementById("menuForm");

    if(form) {
        form.addEventListener("submit", function(event){
            const button = event.submitter || document.activeElement;
            const acao = button ? button.value : "desconhecida";

            const confirmar = window.confirm("Confimra a ação: " + acao + "?");

            if(!confirmar) {
                event.preventDefault(); //Cancela o envio
                console.log("Envio Calncelado");
            } else {
                console.log("Envio confirmado para o PHP");
            }
        })
    }
})