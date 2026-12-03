
# Bloco 17

Loja virtual de streetwear desenvolvida como projeto escolar por Pedro Kennedy e João Pedro, estudantes do curso técnico em Informática do IFBA — Campus Eunápolis.

O sistema permite cadastrar usuários, consultar produtos, montar um carrinho, registrar pedidos e gerenciar a loja através de um painel administrativo.

## Sobre o projeto

O projeto utiliza HTML, CSS e JavaScript no frontend, PHP no backend e MySQL para o armazenamento de dados.

O catálogo de produtos é consultado diretamente no banco de dados, permitindo o gerenciamento de produtos, preços, imagens e estoque pelo painel administrativo.

## Tecnologias utilizadas

- HTML5
- CSS3
- JavaScript
- PHP
- MySQL
- MySQLi
- Composer
- PHPMailer
- XAMPP

## Fluxo principal

1. A página `main.html` apresenta a loja e suas categorias.
2. O usuário acessa uma categoria e seleciona um produto.
3. A página `produto.php` consulta os detalhes do produto.
4. O JavaScript armazena os itens do carrinho no `localStorage`.
5. O usuário pode alterar quantidades, remover itens e aplicar o cupom `17`, que concede 20% de desconto.
6. O sistema verifica se o usuário está autenticado.
7. Os dados do pedido são enviados ao PHP no formato JSON.
8. O servidor valida os preços e o estoque, registra o pedido e atualiza o banco.
9. O cliente recebe um e-mail com as informações do pedido.

## Páginas principais

| Arquivo | Função |
| --- | --- |
| `main.html` | Página inicial da loja. |
| `camisas.html` | Catálogo de camisas. |
| `shorts.html` | Catálogo de shorts. |
| `produto.php` | Detalhes do produto selecionado. |
| `carrinho.html` | Carrinho e finalização do pedido. |
| `login.html` | Formulário de login. |
| `cadrastro1.html` | Cadastro de dados pessoais e endereço. |
| `cadrastro2.html` | Cadastro de e-mail e senha. |
| `verificar_email.php` | Verificação do e-mail cadastrado. |
| `erro.html` | Página de categorias indisponíveis. |

## Organização dos arquivos

```text
.
├── admin/
│   ├── index.php           Dashboard administrativo
│   ├── login.php           Login administrativo
│   ├── menu.php            Menu de navegação
│   ├── proteger.php        Verificação de acesso
│   ├── sair.php            Encerramento da sessão
│   ├── produtos.php        Listagem de produtos
│   ├── produto_novo.php    Cadastro de produtos
│   ├── produto_editar.php  Edição de produtos
│   ├── produto_excluir.php Exclusão de produtos
│   ├── vendas.php          Listagem de vendas
│   ├── venda_detalhes.php  Detalhes dos pedidos
│   └── clientes.php        Listagem de clientes
├── php/
│   ├── conex.php           Conexão com o banco
│   ├── cadastro.php        Gerenciamento de contas
│   ├── login.php           Autenticação
│   ├── sessao.php          Verificação da sessão
│   ├── conta.php           Dados da conta
│   ├── sair.php            Logout
│   ├── produtos.php        Consulta de produtos
│   ├── salvar_venda.php    Registro de pedidos
│   ├── enviar_email.php    Envio de confirmação
│   ├── email_verificacao.php
│   └── upload_produto.php  Upload de imagens
├── JS/                     Scripts JavaScript
├── styles/                 Folhas de estilo
├── imgs/                   Imagens da loja
├── fontes/                 Fontes utilizadas
├── uploads/produtos/       Imagens cadastradas
├── composer.json           Dependências PHP
├── composer.lock
├── .gitignore
└── README.md
```

## Cadastro, login e sessão

O cadastro é realizado em duas etapas, com validação de CPF, verificação de duplicidade e confirmação de e-mail por código.

As senhas são armazenadas utilizando `password_hash()` e verificadas no login através de `password_verify()`.

O PHP utiliza `$_SESSION` para identificar clientes e administradores autenticados.

O usuário também pode consultar, atualizar ou excluir sua conta.

## JavaScript e carrinho

O catálogo é consultado através de `php/produtos.php`, que retorna os produtos cadastrados no formato JSON.

O carrinho é armazenado no navegador com a chave `bloco17_carrinho`. Cada item contém o ID do produto e sua quantidade.

O JavaScript apresenta os valores ao cliente, enquanto o PHP realiza o cálculo definitivo dos preços, descontos e estoque utilizando os dados do banco.

O pagamento é apresentado através de um QR Code Pix, sem integração automática com instituições financeiras.

## Painel administrativo

O painel administrativo permite:

- Visualizar informações da loja.
- Cadastrar, editar e excluir produtos.
- Realizar upload de imagens.
- Gerenciar preços e estoque.
- Ativar e desativar produtos.
- Consultar vendas e seus respectivos itens.
- Consultar clientes cadastrados.

O acesso é restrito aos administradores autenticados.

## Banco de dados

O banco utilizado pela aplicação se chama `Bloco17`.

### Tabela `usuarios`

| Campo | Função |
| --- | --- |
| `id` | Identificador do usuário. |
| `nome_completo` | Nome do usuário. |
| `cpf` | CPF cadastrado. |
| `endereco`, `numero`, `bairro`, `cidade`, `estado`, `cep` | Dados de endereço. |
| `email` | E-mail utilizado no login. |
| `senha` | Hash da senha. |

### Tabela `administradores`

| Campo | Função |
| --- | --- |
| `id` | Identificador do administrador. |
| `nome` | Nome do administrador. |
| `email` | E-mail de acesso. |
| `senha` | Hash da senha. |
| `data_cadastro` | Data de cadastro. |

### Tabela `produtos`

| Campo | Função |
| --- | --- |
| `id` | Identificador do produto. |
| `nome` | Nome do produto. |
| `descricao` | Descrição do produto. |
| `categoria` | Categoria do produto. |
| `preco` | Valor unitário. |
| `estoque` | Quantidade disponível. |
| `imagem` | Caminho da imagem. |
| `ativo` | Disponibilidade no catálogo. |
| `data_cadastro` | Data de cadastro. |

### Tabela `vendas`

| Campo | Função |
| --- | --- |
| `id` | Identificador da venda. |
| `numero_venda` | Número do pedido. |
| `usuario_id` | Identificador do cliente. |
| `data_venda` | Data do pedido. |
| `pagamento` | Forma de pagamento. |
| `total` | Valor total do pedido. |

### Tabela `itens_venda`

| Campo | Função |
| --- | --- |
| `id` | Identificador do item. |
| `venda_id` | Identificador da venda. |
| `nome_produto` | Nome do produto. |
| `quantidade` | Quantidade comprada. |
| `preco_unitario` | Valor unitário. |
| `subtotal` | Valor total do item. |

## Conexão com o banco

O projeto utiliza MySQLi, com a conexão centralizada no arquivo `php/conex.php`.

```php
<?php

$config = require "/opt/lampp/config/banco.php";

$server = $config['host'];
$user = $config['usuario'];
$password = $config['senha'];
$db = $config['banco'];

$conn = new mysqli($server, $user, $password, $db);

$conn->set_charset("utf8mb4");

?>
```

As credenciais ficam armazenadas em um arquivo externo ao projeto.

As consultas com dados externos utilizam `prepare()`, `bind_param()` e `execute()` para evitar SQL Injection.

O registro de vendas utiliza transações para garantir a consistência entre os pedidos e o estoque.

## Envio de e-mails

O projeto utiliza PHPMailer para realizar o envio de e-mails através do protocolo SMTP.

O envio é utilizado para:

- Verificação de e-mail durante o cadastro.
- Confirmação do registro de pedidos.

As configurações SMTP ficam armazenadas em um arquivo externo ao repositório.

## Requisitos

- XAMPP com Apache.
- MySQL ou MariaDB.
- PHP com a extensão MySQLi.
- Composer.
- Banco de dados `Bloco17` configurado.
- Navegador com JavaScript habilitado.
- Servidor SMTP configurado.

## Como executar

1. Coloque o projeto no diretório `htdocs` do XAMPP.
2. Inicie o Apache e o servidor MySQL.
3. Crie o banco de dados `Bloco17` e suas tabelas.
4. Execute `composer install` na pasta do projeto.
5. Configure os arquivos externos de conexão e SMTP:

```text
/opt/lampp/config/banco.php
/opt/lampp/config/smtp.php
```

6. Configure a permissão de escrita do diretório `uploads/produtos/`.
7. Acesse a aplicação pelo navegador.

Loja:

```text
http://localhost/paranhosphp/projetodupla/main.html
```

Painel administrativo:

```text
http://localhost/paranhosphp/projetodupla/admin/login.php
```

## Dependências externas

- ViaCEP — consulta de endereços.
- Remix Icon — ícones.
- GSAP — animações.
- Google Fonts — tipografia.
- PHPMailer — envio de e-mails.

## Limitações conhecidas

- Algumas categorias ainda não foram implementadas.
- A recuperação de senha ainda não está disponível.
- A confirmação do pagamento Pix não é automática.
- O estoque é atualizado no momento do registro do pedido.
- O projeto não possui testes automatizados.

## Autoria

Projeto desenvolvido por Pedro Kennedy e João Pedro.

Instituto Federal da Bahia — Campus Eunápolis.

Curso Técnico em Informática.
