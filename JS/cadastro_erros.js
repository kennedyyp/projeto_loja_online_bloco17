
const parametrosCadastro = new URLSearchParams(
    window.location.search
);

const erroCadastro = parametrosCadastro.get('erro');

const mensagensCadastro = {

    login_invalido: {
    texto: 'E-mail ou senha incorretos.',
    campo: null
},

    aguarde_codigo: {
    texto: 'Aguarde 60 segundos antes de solicitar outro código.',
    campo: null
},

limite_envios: {
    texto: 'Limite de envios atingido. Tente novamente mais tarde.',
    campo: null
},

erro_smtp: {
    texto: 'Falha no servidor de e-mail. Tente novamente mais tarde.',
    campo: null
},

    cpf_invalido: {
        texto: 'O CPF informado é inválido.',
        campo: 'cpf'
    },

    cpf_existente: {
        texto: 'Este CPF já está cadastrado.',
        campo: 'cpf'
    },

    email_invalido: {
        texto: 'Informe um endereço de e-mail válido.',
        campo: 'email'
    },

    email_existente: {
        texto: 'Este e-mail não está disponível para cadastro.',
        campo: 'email'
    },

    senha_invalida: {
        texto: 'A senha deve possuir entre 8 e 72 bytes.',
        campo: 'password'
    },

    dados_invalidos: {
        texto: 'Verifique os dados informados.',
        campo: null
    },

    etapa_incompleta: {
        texto: 'Preencha a primeira etapa do cadastro.',
        campo: null
    },

    erro_email: {
        texto: 'Não foi possível enviar o código. Aguarde e tente novamente.',
        campo: 'email'
    },

    duplicado: {
        texto: 'O CPF ou e-mail informado já está cadastrado.',
        campo: null
    }

};


function mostrarMensagemCadastro(texto, sucesso = false) {

    const formulario = document.querySelector('.login_form');

    if (!formulario) {
        return;
    }

    const mensagem = document.createElement('div');

    mensagem.className = 'cadastro-alerta';

    mensagem.setAttribute('role', 'alert');

    if (sucesso) {
        mensagem.classList.add('sucesso');
    }

    const icone = document.createElement('i');

    icone.className = sucesso
        ? 'ri-checkbox-circle-line'
        : 'ri-error-warning-line';

    mensagem.appendChild(icone);

    mensagem.appendChild(
        document.createTextNode(texto)
    );

    formulario.prepend(mensagem);

}


if (
    erroCadastro &&
    Object.hasOwn(mensagensCadastro, erroCadastro)
) {

    const dados = mensagensCadastro[erroCadastro];

    mostrarMensagemCadastro(dados.texto);

    if (dados.campo) {

        const campo = document.getElementById(dados.campo);

        if (campo) {

            campo.setAttribute('aria-invalid', 'true');

            campo.closest('.login_box')
                ?.classList.add('campo-invalido');

        }

    }

}


if (parametrosCadastro.get('cadastro') === 'sucesso') {

    mostrarMensagemCadastro(
        'Cadastro confirmado! Você já pode acessar sua conta.',
        true
    );

}


// Remove os parâmetros da URL
if (
    erroCadastro ||
    parametrosCadastro.has('cadastro')
) {

    parametrosCadastro.delete('erro');
    parametrosCadastro.delete('cadastro');

    const consulta = parametrosCadastro.toString();

    history.replaceState(
        null,
        '',
        window.location.pathname +
        (consulta ? '?' + consulta : '') +
        window.location.hash
    );

}
