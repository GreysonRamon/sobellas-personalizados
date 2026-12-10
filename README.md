# SoBellas Personalizados — Loja de Personalizados para Festas

Site de pedidos da **SoBellas Personalizados** (personalizados para festas,
Recife/PE). O cliente monta o pedido no site — catálogo, carrinho, taxa de
entrega e forma de pagamento — e no final o pedido é enviado para o
WhatsApp da loja como uma mensagem pronta.

> ⚠️ **O pedido não é salvo no banco de dados.** O carrinho existe só no
> navegador do cliente; se a página for recarregada, ele esvazia. O pedido
> só passa a existir quando chega no WhatsApp da loja.

> 🔴 **ATENÇÃO — antes de usar:** o número de WhatsApp configurado é um
> número falso (`(81) 99999-9999`). Troque pelo número real da loja em
> `config/config.php`, senão os pedidos não chegam a lugar nenhum.

## Como rodar no seu computador (XAMPP)

1. Copie esta pasta para dentro do `htdocs` do XAMPP
   (ex.: `C:\xampp\htdocs\sobellas_personalizados`).
2. Ligue o **Apache** e o **MySQL** no painel do XAMPP.
3. Abra o phpMyAdmin (http://localhost/phpmyadmin), vá na aba
   **Importar**, escolha o arquivo `banco.sql` desta pasta e clique em
   **Executar**. Isso cria o banco `sobellas_db` e a tabela `produtos`
   com 3 produtos de exemplo.
4. Abra http://localhost/sobellas_personalizados no navegador.

## Estrutura de pastas

| Pasta / arquivo | Para que serve |
|---|---|
| `index.php` | A página da loja. Junta tudo e mostra o HTML. |
| `config/config.php` | **Dados da loja e do banco** (nome, WhatsApp, endereço). É aqui que você muda essas informações. |
| `src/conexao.php` | Ligação com o MySQL (PDO) e a busca dos produtos. |
| `src/funcoes.php` | Funções auxiliares: `esc()`, `jsTexto()` e `brl()`. |
| `assets/css/style.css` | Toda a aparência da página. |
| `assets/js/script.js` | Carrinho, total, comprovante e envio para o WhatsApp. |
| `assets/img/` | Imagens: `fundo.jpg` (fundo do banner) e `logo.jpg`. |
| `banco.sql` | Criação do banco e da tabela `produtos` (+ exemplos). |
| `.gitignore` | Lista do que o Git não deve enviar ao GitHub. |

## Como mudar os dados da loja

Edite só o arquivo `config/config.php`:

- **WhatsApp:** troque o número em `whatsapp` (só números, com 55 + DDD)
  e a versão bonita em `whatsapp_formatado`.
- **Endereço e horário:** troque `endereco` e `horario`.
- **Instagram:** troque o nome e o link.

## Como cadastrar produtos

No phpMyAdmin, abra o banco `sobellas_db`, a tabela `produtos`
e use a aba **Inserir**:

- `nome` — ex.: "Topo de bolo personalizado"
- `categoria` — ex.: "Topos", "Caixas", "Lembrancinhas"
- `preco` — ex.: 25.00
- `descricao` — texto curto que aparece no cartão do produto
- `tem_opcao` — `1` se o produto tem escolha (tema padrão ou com
  nome/idade), `0` se não tem

## O que foi melhorado nesta versão

- **Organização:** antes o CSS e o JavaScript estavam misturados com o
  HTML ou em arquivos soltos na raiz. Agora cada parte tem seu lugar
  (veja a tabela acima) — fica muito mais fácil achar e mudar as coisas.
- **Arquivo duplicado removido:** existia uma cópia antiga da página
  inteira dentro da pasta de imagens (`img/index.php`). Era uma versão
  velha, com o CSS e o JavaScript grudados no HTML e com os caminhos
  das imagens quebrados. Foi apagada — a versão certa é o `index.php`
  da raiz do projeto.
- **CSS consertado:** o `style.css` tinha a folha de estilo inteira
  colada de novo dentro da regra do botão (`.btn-warning`). O navegador
  ignorava a cópia, mas o arquivo estava confuso. A duplicata foi
  removida; sobrou só uma versão de cada regra.
- **Segurança:** a ligação com o banco agora usa **PDO com consultas
  preparadas** (proteção contra SQL injection); todo texto que vem do
  banco passa por `esc()` antes de aparecer na tela (proteção contra
  XSS); o nome do produto vai para o JavaScript com `jsTexto()`
  (antes usava `addslashes()`, que não protegia direito); e se o banco
  falhar, o visitante vê uma mensagem amigável — o erro técnico vai
  só para o registro do servidor, sem expor detalhes.
- **Senha fora do código:** a senha do banco não está mais escrita no
  código. Ela é lida de uma variável de ambiente (`DB_PASS`) e só usa
  o padrão do XAMPP local (root sem senha) quando não há variável.
- **Número do WhatsApp num lugar só:** antes o número estava escrito
  em dois lugares diferentes (no topo do `index.php` e fixo dentro do
  `script.js`). Agora ele fica só no `config.php` e chega ao JavaScript
  pelo objeto `window.LOJA`. Trocar o número = mudar um lugar só.
- **Banco documentado:** o arquivo `banco.sql` cria a tabela
  `produtos` com as colunas exatas que o site usa.
- **Imagens com o nome certo:** os arquivos se chamavam `.png`, mas o
  conteúdo é JPEG de verdade. Agora se chamam `.jpg`.

## O que ainda falta fazer

- [ ] **URGENTE:** colocar o número real do WhatsApp da loja em
      `config/config.php` (hoje está o falso `99999-9999`).
- [ ] Completar o endereço (hoje só diz "Recife / PE") em
      `config/config.php`.
- [ ] O site precisa de internet para carregar o Bootstrap (visual) —
      sem internet a página perde a formatação. Para o plano futuro de
      um sistema sem internet, será preciso baixar esses arquivos e
      guardar dentro do projeto.
- [ ] O número do pedido (`#1024` etc.) é sorteado na hora e pode se
      repetir. Quando os pedidos passarem a ser salvos no banco, o
      número deve vir do banco (um por pedido, sem repetir).
