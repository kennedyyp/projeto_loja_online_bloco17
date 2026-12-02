
const CUPONS = {
    "17": 20
};

let cupomAtivo = "";
let descontoAtivo = 0;
let pagamentoSelecionado = "PIX";
let enviandoPedido = false;


// Formata valores monetários
function moeda(valor) {

    return valor.toLocaleString("pt-BR", {
        style: "currency",
        currency: "BRL"
    });

}


// Protege textos utilizados no HTML
function escapar(texto) {

    const elemento = document.createElement("div");

    elemento.textContent = texto ?? "";

    return elemento.innerHTML
        .replaceAll('"', "&quot;")
        .replaceAll("'", "&#39;");

}


// Recupera os itens do carrinho
function lerCarrinho() {

    try {

        const itens = JSON.parse(
            localStorage.getItem("bloco17_carrinho") || "[]"
        );

        if (!Array.isArray(itens)) return [];

        return itens.filter(item =>
            item &&
            Number.isInteger(item.id) &&
            item.id > 0 &&
            Number.isInteger(item.quantidade) &&
            item.quantidade > 0
        );

    } catch {

        return [];

    }

}


// Salva o carrinho no navegador
function salvarCarrinho(carrinho) {

    localStorage.setItem(
        "bloco17_carrinho",
        JSON.stringify(carrinho)
    );

}


// Busca um produto no catálogo
function buscarProduto(id) {

    return CATALOGO.find(produto => produto.id === id);

}


// Adiciona produtos ao carrinho
async function adicionarAoCarrinho(id, quantidade = 1) {

    const produtos = await catalogoPronto;

    if (!produtos) {
        mostrarFeedback("Erro ao carregar produtos.");
        return false;
    }

    if (!Number.isInteger(quantidade) || quantidade < 1) {
        return false;
    }

    const produto = buscarProduto(id);

    if (!produto) {
        mostrarFeedback("Produto indisponível.");
        return false;
    }

    const carrinho = lerCarrinho();

    const item = carrinho.find(i => i.id === id);

    const quantidadeAtual = item ? item.quantidade : 0;

    if (quantidadeAtual + quantidade > produto.estoque) {

        mostrarFeedback("Estoque insuficiente.");

        return false;

    }

    if (item) {

        item.quantidade += quantidade;

    } else {

        carrinho.push({
            id: id,
            quantidade: quantidade
        });

    }

    salvarCarrinho(carrinho);

    mostrarFeedback(produto.nome + " adicionado ao carrinho!");

    return true;

}


// Calcula o total estimado
function calcularTotal() {

    let subtotal = 0;

    lerCarrinho().forEach(item => {

        const produto = buscarProduto(item.id);

        if (produto) {

            subtotal += Math.round(produto.preco * 100)
                * item.quantidade;

        }

    });

    return Math.round(
        subtotal * (100 - descontoAtivo) / 100
    ) / 100;

}


// Atualiza os valores exibidos
function atualizarTotal() {

    const total = calcularTotal();

    const totalCarrinho = document.getElementById("totalValor");

    const totalConfirmacao = document.getElementById("totalConfirmacao");

    if (totalCarrinho) {
        totalCarrinho.textContent = moeda(total);
    }

    if (totalConfirmacao) {
        totalConfirmacao.textContent = moeda(total);
    }

}


// Renderiza os produtos do carrinho
function renderizarCarrinho() {

    const tbody = document.querySelector("#secaoCarrinho tbody");

    if (!tbody) return;

    tbody.innerHTML = "";

    const carrinho = lerCarrinho();

    if (carrinho.length === 0) {

        tbody.innerHTML = `
            <tr>
                <td colspan="5" style="text-align:center;padding:48px;">
                    Seu carrinho está vazio
                </td>
            </tr>
        `;

        atualizarTotal();
        return;

    }


    carrinho.forEach(item => {

        const produto = buscarProduto(item.id);

        const tr = document.createElement("tr");

        tr.dataset.id = item.id;


        // Produto removido ou desativado
        if (!produto) {

            tr.innerHTML = `
                <td colspan="4">Produto indisponível</td>

                <td>
                    <button class="remove"
                            onclick="removerItem(${item.id})">
                        <i class="ri-close-fill"></i>
                    </button>
                </td>
            `;

            tbody.appendChild(tr);

            return;

        }


        const subtotal = produto.preco * item.quantidade;

        tr.innerHTML = `

            <td>
                <div class="produto">

                    <img src="${escapar(produto.img || "imgs/logo.png")}"
                         alt="${escapar(produto.nome)}">

                    <div class="info">

                        <div class="name">
                            ${escapar(produto.nome)}
                        </div>

                        <div class="categoria">
                            ${escapar(produto.categoria)}
                        </div>

                    </div>

                </div>
            </td>

            <td>${moeda(produto.preco)}</td>

            <td>
                <div class="ajeita">

                    <button class="qty-btn"
                            onclick="alterarQuantidade(${item.id}, -1)">
                        -
                    </button>

                    <span class="qty-num">
                        ${item.quantidade}
                    </span>

                    <button class="qty-btn"
                            onclick="alterarQuantidade(${item.id}, 1)">
                        +
                    </button>

                </div>
            </td>

            <td>${moeda(subtotal)}</td>

            <td>
                <button class="remove"
                        onclick="removerItem(${item.id})">

                    <i class="ri-close-fill"></i>

                </button>
            </td>

        `;

        tbody.appendChild(tr);

    });

    atualizarTotal();

}


// Altera a quantidade de um item
function alterarQuantidade(id, delta) {

    const carrinho = lerCarrinho();

    const item = carrinho.find(i => i.id === id);

    const produto = buscarProduto(id);

    if (!item || !produto) return;

    const novaQuantidade = item.quantidade + delta;

    if (novaQuantidade <= 0) {

        removerItem(id);
        return;

    }

    if (delta > 0 && novaQuantidade > produto.estoque) {

        mostrarFeedback("Limite de estoque atingido.");
        return;

    }

    item.quantidade = novaQuantidade;

    salvarCarrinho(carrinho);

    renderizarCarrinho();

}


// Remove um produto
function removerItem(id) {

    const carrinho = lerCarrinho().filter(
        item => item.id !== id
    );

    salvarCarrinho(carrinho);

    renderizarCarrinho();

}


// Configura o cupom
function iniciarCupom() {

    const botao = document.querySelector(".btn-cupom");

    const input = document.getElementById("inputCupom");

    const aviso = document.getElementById("cupomOk");

    if (!botao || !input || !aviso) return;

    botao.onclick = function() {

        const codigo = input.value.trim().toUpperCase();

        cupomAtivo = "";
        descontoAtivo = 0;

        if (Object.hasOwn(CUPONS, codigo)) {

            cupomAtivo = codigo;
            descontoAtivo = CUPONS[codigo];

            aviso.textContent =
                "Cupom aplicado — " + descontoAtivo + "% de desconto";

            aviso.style.color = "#5eb87a";

            input.style.borderColor = "#5eb87a";

        } else {

            aviso.textContent = "Cupom inválido";

            aviso.style.color = "#C1121F";

            input.style.borderColor = "#C1121F";

        }

        aviso.style.display = "block";

        atualizarTotal();

    };

}


// Seleciona a forma de pagamento
function selectPayment(elemento) {

    document.querySelectorAll(".payment-option")
        .forEach(opcao => opcao.classList.remove("selected"));

    elemento.classList.add("selected");

    pagamentoSelecionado = elemento.querySelector("input").value;

}


// Verifica a disponibilidade dos itens
function validarCarrinho() {

    const carrinho = lerCarrinho();

    if (carrinho.length === 0) {

        mostrarFeedback("Seu carrinho está vazio!");

        return false;

    }

    for (const item of carrinho) {

        const produto = buscarProduto(item.id);

        if (!produto) {

            mostrarFeedback("Remova os produtos indisponíveis.");

            return false;

        }

        if (item.quantidade > produto.estoque) {

            mostrarFeedback("Estoque insuficiente: " + produto.nome);

            return false;

        }

    }

    return true;

}


// Verifica o login e abre a confirmação
async function irParaConfirmacao() {

    if (!await catalogoPronto) {

        mostrarFeedback("Erro ao carregar produtos.");

        return;

    }

    if (!validarCarrinho()) return;

    try {

        const resposta = await fetch("php/sessao.php");

        if (!resposta.ok) {
            throw new Error("Erro na sessão.");
        }

        const texto = await resposta.text();

        const partes = texto.trim().split("|");

        if (partes[0] !== "ok") {

            localStorage.setItem(
                "bloco17_redirect",
                "carrinho.html"
            );

            window.location.href = "login.html";

            return;

        }

        document.getElementById("secaoCarrinho").style.display = "none";

        document.getElementById("secaoConfirmacao").style.display = "block";

        renderizarConfirmacao();

        exibirUsuario(partes[1], partes[2]);

    } catch {

        mostrarFeedback("Erro ao verificar login.");

    }

}


// Volta para o carrinho
function voltarCarrinho() {

    document.getElementById("secaoConfirmacao").style.display = "none";

    document.getElementById("secaoCarrinho").style.display = "block";

}


// Exibe os produtos na confirmação
function renderizarConfirmacao() {

    const tbody = document.getElementById("tbodyConfirmacao");

    if (!tbody) return;

    tbody.innerHTML = "";

    lerCarrinho().forEach(item => {

        const produto = buscarProduto(item.id);

        if (!produto) return;

        const tr = document.createElement("tr");

        tr.innerHTML = `

            <td>
                <div class="produto">

                    <img src="${escapar(produto.img || "imgs/logo.png")}"
                         alt="${escapar(produto.nome)}">

                    <div class="info">

                        <div class="name">
                            ${escapar(produto.nome)}
                        </div>

                        <div class="categoria">
                            ${escapar(produto.categoria)}
                        </div>

                    </div>

                </div>
            </td>

            <td>${moeda(produto.preco)}</td>

            <td>${item.quantidade}</td>

            <td>${moeda(produto.preco * item.quantidade)}</td>

        `;

        tbody.appendChild(tr);

    });

    atualizarTotal();

}


// Exibe o cliente logado
function exibirUsuario(nome, email) {

    const elemento = document.getElementById("usuarioWrap");

    if (!elemento) return;

    elemento.innerHTML = `

        <div class="usuario-info">

            <span class="total-label">Comprando como</span>

            <div class="usuario-email">

                <i class="ri-user-fill"></i>

                ${escapar(email)} — ${escapar(nome)}

            </div>

        </div>

    `;

}


// Registra o pedido
async function confirmarPedido() {

    if (enviandoPedido) return;

    if (!validarCarrinho()) return;

    enviandoPedido = true;

    const botao = document.querySelector(
        '#secaoConfirmacao .btn-finalizar'
    );

    if (botao) {

        botao.disabled = true;

        botao.textContent = "Registrando pedido...";

    }

    try {

        const resposta = await fetch("php/salvar_venda.php", {

            method: "POST",

            headers: {
                "Content-Type": "application/json"
            },

            body: JSON.stringify({

                itens: lerCarrinho().map(item => ({
                    id: item.id,
                    quantidade: item.quantidade
                })),

                cupom: cupomAtivo,

                pagamento: pagamentoSelecionado

            })

        });

        const texto = await resposta.text();

        const partes = texto.trim().split("|");

        if (resposta.ok && partes[0] === "ok") {

            localStorage.removeItem("bloco17_carrinho");

            mostrarFeedback(
                "Pedido #" + partes[1] + " registrado!"
            );

            setTimeout(function() {

                window.location.href = "main.html";

            }, 2500);

            return;

        }

        mostrarFeedback(
            partes[0] === "erro"
                ? partes[1] || "Erro ao registrar pedido."
                : "Erro ao registrar pedido."
        );

    } catch {

        mostrarFeedback("Erro de conexão. Confira seus pedidos antes de tentar novamente.");

    }

    enviandoPedido = false;

    if (botao) {

        botao.disabled = false;

        botao.textContent = "Confirmar Compra";

    }

}


// Inicialização
document.addEventListener("DOMContentLoaded", async function() {

    if (!document.getElementById("secaoCarrinho")) return;

    const produtos = await catalogoPronto;

    if (!produtos) {

        mostrarFeedback("Erro ao carregar catálogo.");

        return;

    }

    renderizarCarrinho();

    iniciarCupom();

});
