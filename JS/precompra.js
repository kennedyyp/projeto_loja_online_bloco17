
const paginaProduto = document.querySelector(".container[data-id]");

const idProduto = Number(paginaProduto.dataset.id);
const estoqueProduto = Number(paginaProduto.dataset.estoque);

let quantidadeProduto = 1;

// Contador de quantidade
if (estoqueProduto > 0) {

    document.getElementById("mais").onclick = function() {

        if (quantidadeProduto < estoqueProduto) {

            quantidadeProduto++;

            document.getElementById("qty").textContent =
                quantidadeProduto;

        }

    };

    document.getElementById("menos").onclick = function() {

        if (quantidadeProduto > 1) {

            quantidadeProduto--;

            document.getElementById("qty").textContent =
                quantidadeProduto;

        }

    };

}

// Adiciona ao carrinho
async function salvarCarrinhoBotao() {

    await adicionarAoCarrinho(
        idProduto,
        quantidadeProduto
    );

}

// Adiciona e abre o carrinho
async function comprarAgora() {

    const adicionado = await adicionarAoCarrinho(
        idProduto,
        quantidadeProduto
    );

    if (adicionado) {

        window.location.href = "carrinho.html";

    }

}
