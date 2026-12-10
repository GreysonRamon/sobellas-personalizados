<?php
// ==========================================================================
// SOBELLAS PERSONALIZADOS — página da loja (ponto de entrada do site)
// --------------------------------------------------------------------------
// O QUE ESTE ARQUIVO FAZ?
// É a página que o cliente abre no navegador: mostra o catálogo com os
// produtos personalizados do banco de dados, o carrinho e o formulário
// do pedido. O pedido não é salvo no banco: no final, ele é enviado
// para o WhatsApp da loja como uma mensagem pronta.
//
// COMO ESTÁ ORGANIZADO (cada parte num lugar):
// - config/config.php  -> dados da loja e do banco (nome, WhatsApp...)
// - src/conexao.php    -> ligação com o banco e busca dos produtos
// - src/funcoes.php    -> ferramentas: esc(), jsTexto() e brl()
// - assets/css/style.css -> toda a aparência da página
// - assets/js/script.js  -> carrinho, total, comprovante e WhatsApp
// Este arquivo só JUNTA tudo isso e mostra o HTML. Ele não guarda
// senha nenhuma e não fala com o banco diretamente.
//
// COMO A PÁGINA É MONTADA?
// 1. Carrega as configurações e as funções.
// 2. Tenta buscar os produtos no banco (dentro de try/catch).
// 3. Mostra o HTML: se deu tudo certo, os cartões dos produtos;
//    se o banco falhou, uma mensagem amigável (sem mostrar o erro
//    técnico para o visitante — o detalhe vai para o registro de
//    erros do servidor, com error_log).
// ==========================================================================

require __DIR__ . '/src/funcoes.php';
require __DIR__ . '/src/conexao.php';

// Carrega as configurações (o arquivo devolve um vetor com 'banco' e 'loja').
$config = require __DIR__ . '/config/config.php';
$loja   = $config['loja'];

// $produtos = null significa "não consegui falar com o banco".
// $produtos = [] (vazio) significa "falei com o banco, mas não há produtos".
$produtos  = null;
$erroBanco = false;

try {
    $pdo      = conectarBanco($config['banco']);
    $produtos = buscarProdutos($pdo);
} catch (PDOException $e) {
    // Guarda o erro técnico no registro do servidor e mostra ao
    // visitante só uma mensagem amigável (veja o HTML mais abaixo).
    error_log('SoBellas - erro no banco: ' . $e->getMessage());
    $erroBanco = true;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo esc($loja['nome']); ?> - Personalizados</title>
    <!-- Bootstrap (visual pronto) e ícones, carregados da internet.
         Atenção: sem internet estes arquivos não carregam — é um ponto
         a resolver se a loja um dia virar um sistema sem internet. -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <!-- Nosso estilo próprio, separado em arquivo próprio. -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- BANNER COM LOGO E FUNDO -->
<div class="hero-banner text-center mb-4">
    <div class="mb-2">
        <img src="assets/img/logo.jpg" alt="SoBellas Personalizados" style="max-height: 110px; width: auto; border-radius: 50%; box-shadow: 0 4px 10px rgba(0,0,0,0.15); background: white; padding: 4px;">
    </div>
    <p class="mb-2 fs-5" style="color: #4a2e35; font-weight: 600;"><?php echo esc($loja['slogan']); ?></p>

    <div class="d-flex justify-content-center gap-2 mt-2">
        <a href="<?php echo esc($loja['instagram_url']); ?>" target="_blank" class="btn btn-outline-dark btn-sm rounded-pill px-3 shadow-sm" style="border-color: #d14975; color: #d14975; background: #fff;">
            <i class="bi bi-instagram me-1"></i> Instagram
        </a>
    </div>
</div>

<div class="container pb-5">
    <div class="row g-4">
        <!-- CATÁLOGO: os produtos vêm do banco de dados -->
        <div class="col-lg-8">
            <h4 class="fw-bold mb-3" style="color: #7b435b;"><i class="bi bi-heart-fill me-2" style="color: #ffb6c1;"></i>Catálogo de Personalizados</h4>

            <div class="row g-3">
                <?php if ($erroBanco): ?>
                    <!-- O banco falhou: avisamos sem expor o erro técnico. -->
                    <div class="col-12">
                        <div class="alert alert-warning">
                            Estamos com um problema temporário para carregar o catálogo.
                            Tente novamente em alguns minutos ou fale conosco no Instagram.
                        </div>
                    </div>
                <?php elseif (empty($produtos)): ?>
                    <div class="col-12"><p class="text-muted">Nenhum produto cadastrado no banco de dados.</p></div>
                <?php else: ?>
                    <?php foreach ($produtos as $produto): ?>
                        <?php
                        // Preparamos os dados ANTES de mostrar na tela:
                        // (int) e (float) garantem que id e preço são números
                        // de verdade, mesmo que o banco devolva texto.
                        // Isso evita erros no JavaScript do botão "Adicionar".
                        // O isset() no tem_opcao é uma proteção extra: se a
                        // tabela foi criada sem essa coluna, a página não
                        // quebra — o produto só aparece sem escolha.
                        $id        = (int) $produto['id'];
                        $nome      = $produto['nome'];
                        $categoria = $produto['categoria'];
                        $precoNum  = (float) $produto['preco'];
                        $descricao = $produto['descricao'];
                        $temOpcao  = isset($produto['tem_opcao']) ? (int) $produto['tem_opcao'] === 1 : false;
                        ?>
                        <div class="col-md-6">
                            <div class="card card-produto p-3 h-100">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <span class="badge badge-cat px-2 py-1 rounded"><?php echo esc($categoria); ?></span>
                                    <span class="fw-bold text-danger fs-5">R$ <?php echo brl($precoNum); ?></span>
                                </div>
                                <h5 class="fw-bold mb-1 fs-6" style="color: #4a2e35;"><?php echo esc($nome); ?></h5>
                                <p class="text-muted small mb-3"><?php echo esc($descricao); ?></p>

                                <div class="mt-auto">
                                    <?php if ($temOpcao): ?>
                                        <select class="form-select form-select-sm mb-2" id="opcao_<?php echo $id; ?>">
                                            <option value="Tema Padrão">Tema Padrão</option>
                                            <option value="Personalizado com Nome/Idade">Personalizado com Nome/Idade</option>
                                        </select>
                                    <?php endif; ?>

                                    <div class="d-flex gap-2">
                                        <input type="number" class="form-control form-control-sm text-center" id="qtd_<?php echo $id; ?>" value="1" min="1" style="width: 70px;">
                                        <!-- O nome do produto vai para o JavaScript
                                             com jsTexto(): é o jeito seguro de passar
                                             texto do PHP para o JS (veja src/funcoes.php).
                                             O preço vai como número e a quantidade é
                                             lida do campo ao lado pelo id "qtd_ID". -->
                                        <button class="btn btn-warning btn-sm w-100 fw-bold shadow-sm" onclick="adicionarAoCarrinho(<?php echo jsTexto($nome); ?>, <?php echo $precoNum; ?>, 'qtd_<?php echo $id; ?>', <?php echo $temOpcao ? "'opcao_{$id}'" : 'null'; ?>)">
                                            Adicionar
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <!-- CARRINHO & CHECKOUT -->
        <div class="col-lg-4">
            <div class="card card-produto p-3 cart-fixed">
                <h5 class="fw-bold mb-3" style="color: #7b435b;"><i class="bi bi-bag-heart-fill me-2" style="color: #ffb6c1;"></i>Seu Carrinho</h5>

                <div id="lista-carrinho" class="mb-3">
                    <p class="text-muted small text-center my-3">Seu carrinho está vazio.</p>
                </div>

                <hr style="border-color: #f7d6e0;">

                <div class="d-flex justify-content-between fs-5 fw-bold mb-3" style="color: #4a2e35;">
                    <span>Total:</span>
                    <span id="valor-total" class="text-danger">R$ 0,00</span>
                </div>

                <!-- FORMULÁRIO DO CLIENTE
                     Atenção: este formulário NÃO envia nada para o servidor.
                     Os dados são lidos pelo JavaScript (assets/js/script.js)
                     e viram uma mensagem de WhatsApp. O CPF é opcional e
                     só vai para o WhatsApp se o cliente digitar. -->
                <div>
                    <div class="mb-2">
                        <input type="text" id="cliente_nome" class="form-control form-control-sm" placeholder="Seu Nome Completo *">
                    </div>

                    <div class="mb-2">
                        <input type="text" id="cliente_cpf" class="form-control form-control-sm" placeholder="CPF para Nota Fiscal (Opcional)">
                    </div>

                    <div class="mb-2">
                        <select id="tipo_entrega" class="form-select form-select-sm" onchange="alternarTipoEntrega()">
                            <option value="Retirada na Loja">Retirar na Loja (Grátis)</option>
                            <option value="Entrega em Domicílio">Entrega em Domicílio</option>
                        </select>
                    </div>

                    <div id="bloco_entrega" class="d-none">
                        <div class="mb-2">
                            <input type="text" id="cliente_endereco" class="form-control form-control-sm" placeholder="Rua, Número e Bairro *">
                        </div>
                        <div class="mb-2">
                            <label class="form-label small mb-0 text-muted">Região / Taxa de Entrega</label>
                            <select id="taxa_entrega" class="form-select form-select-sm" onchange="atualizarTaxaSelecionada()">
                                <option value="0" data-nome="Retirada / Centro Próximo">Centro / Próximo - Grátis</option>
                                <option value="10.00" data-nome="Bairro Região 1">Região 1 (Até 5km) - R$ 10,00</option>
                                <option value="15.00" data-nome="Bairro Região 2">Região 2 (De 5km a 10km) - R$ 15,00</option>
                            </select>
                        </div>
                    </div>

                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label small mb-0 text-muted">Data da Festa</label>
                            <input type="date" id="data_agendada" class="form-control form-control-sm">
                        </div>
                        <div class="col-6">
                            <label class="form-label small mb-0 text-muted">Horário</label>
                            <input type="time" id="horario_agendado" class="form-control form-control-sm" value="12:00">
                        </div>
                    </div>

                    <div class="mb-3">
                        <select id="forma_pagamento" class="form-select form-select-sm">
                            <option value="PIX">Pagamento via PIX</option>
                            <option value="Cartão de Crédito">Cartão de Crédito (Link InfinitePay)</option>
                            <option value="Dinheiro">Dinheiro</option>
                        </select>
                    </div>

                    <button class="btn btn-success w-100 fw-bold py-2 shadow-sm" onclick="abrirComprovante()" style="background-color: #d14975; border-color: #d14975;">
                        <i class="bi bi-whatsapp me-2"></i>Ver Comprovante e Enviar
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- RODAPÉ -->
<footer class="text-white pt-4 pb-3 mt-5" style="background-color: #5a2a38;">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <h5 class="fw-bold" style="color: #ffb6c1;"><?php echo esc($loja['nome']); ?></h5>
                <p class="small text-white-50"><?php echo esc($loja['slogan']); ?></p>
                <p class="small text-white-50"><i class="bi bi-clock me-2"></i><?php echo esc($loja['horario']); ?></p>
            </div>
            <div class="col-md-4">
                <h5 class="fw-bold">Contato & Redes Sociais</h5>
                <ul class="list-unstyled small text-white-50">
                    <li class="mb-2">
                        <i class="bi bi-geo-alt-fill text-warning me-2"></i><?php echo esc($loja['endereco']); ?>
                    </li>
                    <li class="mb-2">
                        <a href="<?php echo esc($loja['instagram_url']); ?>" target="_blank" class="text-white-50 text-decoration-none">
                            <i class="bi bi-instagram text-danger me-2"></i><?php echo esc($loja['instagram']); ?>
                        </a>
                    </li>
                </ul>
            </div>
            <div class="col-md-4">
                <h5 class="fw-bold">Pagamento Facilitado</h5>
                <p class="small text-white-50">Aceitamos PIX, Cartão de Crédito (InfinitePay) e Dinheiro.</p>
            </div>
        </div>
        <hr class="border-secondary my-3">
        <div class="text-center small text-white-50">
            &copy; <?php echo date('Y'); ?> <?php echo esc($loja['nome']); ?> Personalizados. Todos os direitos reservados.
        </div>
    </div>
</footer>

<!-- MODAL DE COMPROVANTE
     Fica escondido (display: none) até o cliente clicar em
     "Ver Comprovante e Enviar". O JavaScript preenche os campos
     (comp-cliente, comp-itens, comp-total...) e mostra o modal. -->
<div id="modalComprovante" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); z-index: 9999; justify-content: center; align-items: center;">
    <div style="background: #fff; padding: 25px; border-radius: 15px; width: 90%; max-width: 450px; box-shadow: 0 4px 20px rgba(0,0,0,0.2); font-family: Arial, sans-serif;">
        <div style="text-align: center; border-bottom: 2px dashed #f7d6e0; padding-bottom: 15px; margin-bottom: 15px;">
            <h2 style="margin: 0; color: #d14975; font-size: 20px;"><?php echo esc($loja['nome']); ?> Personalizados</h2>
            <p style="margin: 5px 0 0; font-size: 14px; color: #666;">Comprovante de Solicitação de Orçamento/Pedido</p>
            <p id="comp-data" style="margin: 5px 0 0; font-size: 12px; color: #888;"></p>
        </div>

        <div style="font-size: 14px; color: #333; margin-bottom: 15px;">
            <p style="margin: 4px 0;"><strong>Pedido Nº:</strong> <span id="comp-id">#1024</span></p>
            <p style="margin: 4px 0;"><strong>Cliente:</strong> <span id="comp-cliente">---</span></p>
            <p style="margin: 4px 0;" id="comp-linha-endereco"><strong>Endereço:</strong> <span id="comp-endereco">---</span></p>

            <div id="comp-itens" style="max-height: 140px; overflow-y: auto; border-top: 1px solid #eee; border-bottom: 1px solid #eee; padding: 8px 0; margin: 8px 0;">
                <!-- Itens -->
            </div>

            <p style="margin: 4px 0;" id="comp-linha-taxa"><strong>Taxa de Entrega:</strong> R$ <span id="comp-taxa">0,00</span></p>
            <p style="margin: 4px 0;"><strong>Forma de Pagamento:</strong> <span id="comp-pagamento">PIX</span></p>
            <p style="margin: 8px 0 0 0;"><strong>Total a Pagar:</strong> <span id="comp-total" style="font-size: 16px; color: #d14975; font-weight: bold;">R$ 0,00</span></p>
        </div>

        <div style="display: flex; gap: 8px; flex-direction: column;">
            <button onclick="enviarPedidoWhatsApp()" style="background: #25d366; color: white; border: none; padding: 12px; border-radius: 6px; font-weight: bold; cursor: pointer; font-size: 14px;">
                Enviar Pedido para o WhatsApp 📲
            </button>
            <button onclick="window.print()" style="background: #6c757d; color: white; border: none; padding: 10px; border-radius: 6px; font-weight: bold; cursor: pointer; font-size: 13px;">
                Imprimir / Salvar PDF 🖨️
            </button>
            <button onclick="fecharComprovante()" style="background: transparent; color: #999; border: none; padding: 5px; cursor: pointer; font-size: 12px;">
                Voltar / Editar Carrinho
            </button>
        </div>
    </div>
</div>

<!-- Dados da loja para o JavaScript.
     POR QUE ISTO EXISTE? O arquivo assets/js/script.js é JavaScript puro
     e não pode ter código PHP dentro dele. Então o PHP escreve aqui, numa
     variável global (window.LOJA), o número do WhatsApp e o nome que vai
     no topo da mensagem do pedido. O script.js lê esses valores quando
     precisa. Para trocar o número da loja, basta mudar o config.php. -->
<script>
    window.LOJA = {
        whatsapp: '<?php echo esc($loja['whatsapp']); ?>',
        nome: '<?php echo esc($loja['nome_pedido']); ?>'
    };
</script>
<script src="assets/js/script.js"></script>

</body>
</html>
