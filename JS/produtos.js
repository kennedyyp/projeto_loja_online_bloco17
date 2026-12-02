
let CATALOGO = [];

// Busca os produtos do MySQL
const catalogoPronto = fetch("php/produtos.php", {
    cache: "no-store"
})
.then(resposta => {

    if (!resposta.ok) {
        throw new Error("Erro ao carregar produtos.");
    }

    return resposta.json();

})
.then(produtos => {

    if (!Array.isArray(produtos)) {
        throw new Error("Catálogo inválido.");
    }

    CATALOGO = produtos;

    return produtos;

})
.catch(erro => {

    console.error(erro);

    return null;

});


// Renderiza os produtos da categoria
async function carregarProdutos() {

    const grid = document.querySelector(
        ".grid[data-categoria]"
    );

    if (!grid) return;

    grid.textContent = "Carregando produtos...";

    const produtos = await catalogoPronto;

    grid.textContent = "";

    if (!produtos) {

        grid.textContent = "Erro ao carregar os produtos.";

        return;

    }

    const categoria = grid.dataset.categoria;

    const filtrados = produtos.filter(produto =>

        produto.categoria.toLowerCase() ===
        categoria.toLowerCase()

    );

    if (filtrados.length === 0) {

        grid.textContent = "Nenhum produto disponível.";

        return;

    }

    filtrados.forEach(produto => {

        const card = document.createElement("div");

        card.className = "card";

        card.innerHTML = `
          <a class="produto-link">
    <div class="card-img">
        <img>
    </div>
</a>

            <div class="card-body">

                <div class="card-badge"></div>

                <div class="card-name"></div>

                <div class="card-footer">

                    <span class="price"></span>

                    <button class="add-btn"
                            title="Adicionar ao carrinho">

                        <i class="ri-shopping-cart-2-fill"></i>

                    </button>

                </div>

            </div>
        `;

        const imagem = card.querySelector("img");
        
        card.querySelector(".produto-link").href =
    "produto.php?id=" + produto.id;

        imagem.src = produto.img || "imgs/logo.png";

        imagem.alt = produto.nome;

        card.querySelector(".card-badge").textContent =
            produto.categoria;

        card.querySelector(".card-name").textContent =
            produto.nome;

        card.querySelector(".price").textContent =
            produto.preco.toLocaleString("pt-BR", {
                style: "currency",
                currency: "BRL"
            });

        const botao = card.querySelector(".add-btn");

        if (produto.estoque <= 0) {

            botao.disabled = true;

            botao.title = "Produto esgotado";

            botao.textContent = "—";

        } else {

            botao.onclick = function() {

                adicionarAoCarrinho(produto.id);

            };

        }

        grid.appendChild(card);

    });

}

document.addEventListener(
    "DOMContentLoaded",
    carregarProdutos
);
