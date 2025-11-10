function validarFormulario() {
    let campoProduto = document.getElementById("produto");
    let campoPreco = document.getElementById("preco");
    let mensagem = document.getElementById("mensagem");

    let produto = campoProduto.value.trim();
    let preco = campoPreco.value.trim();

    let botao = document.activeElement.value;

    if (botao === "Mostrar lista" || botao === "Limpar lista") {
        return true;
    }

    if (produto === "") {
        alert("Preencha o nome do produto!");
        campoProduto.focus();
        return false;
    }

    let regexPreco = /^[0-9]+([.,][0-9]+)?$/;

    if (!regexPreco.test(preco)) {
        alert("Preço inválido! Use apenas números e vírgula ou ponto.");
        campoPreco.focus();
        return false;
    }

    const formData = new FormData();
    formData.append("produto", produto);
    formData.append("preco", preco);
    formData.append("acao", "Adicionar");

    fetch("processa.php", {
        method: "POST",
        body: formData
    })
    .then(response => response.text())
    .then(() => {

        mensagem.textContent = "✅ Produto adicionado com sucesso!";
        mensagem.style.color = "green";
        mensagem.style.opacity = "1";


        campoProduto.value = "";
        campoPreco.value = "";


        setTimeout(() => {
            mensagem.style.opacity = "0";
        }, 2000);
    })
    .catch(() => {
        mensagem.textContent = "❌ Erro ao adicionar produto.";
        mensagem.style.color = "red";
    });

    return false;
}
