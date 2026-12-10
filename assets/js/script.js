/* ==========================================================================
   SOBELLAS PERSONALIZADOS - carrinho e pedido (JavaScript)
   --------------------------------------------------------------------------
   O QUE ISTO FAZ?
   Tudo o que acontece no navegador, sem recarregar a pagina:
   montar o carrinho, somar os precos, calcular a taxa de entrega,
   mostrar o comprovante e abrir o WhatsApp com o pedido pronto.

   COMO FUNCIONA?
   - O carrinho e so uma lista guardada na memoria do navegador
     (a variavel "carrinho"). Se a pagina for recarregada, ele esvazia:
     nada e salvo no banco de dados, o pedido so existe quando chega
     no WhatsApp da loja.
   - Os dados da loja (numero do WhatsApp e nome) NAO ficam escritos
     aqui: eles chegam pelo objeto window.LOJA, que o index.php monta
     com os valores do arquivo config/config.php. Assim, para trocar o
     numero da loja, basta mudar UM lugar: o config.php.
   ========================================================================== */

let carrinho = [];
let valorTaxaAtual = 0;
let nomeTaxaAtual = "Grátis";
let numeroPedidoGerado = "";

function adicionarAoCarrinho(nome, preco, idQtd, idOpcao) {
    const qtd = parseInt(document.getElementById(idQtd).value) || 1;
    const opcao = idOpcao ? document.getElementById(idOpcao).value : '';
    const subtotal = preco * qtd;

    carrinho.push({ nome, preco, qtd, opcao, subtotal });
    atualizarCarrinhoHTML();
}

function removerItem(index) {
    carrinho.splice(index, 1);
    atualizarCarrinhoHTML();
}

function atualizarCarrinhoHTML() {
    const container = document.getElementById('lista-carrinho');
    
    if (carrinho.length === 0) {
        container.innerHTML = '<p class="text-muted small text-center my-3">Seu carrinho está vazio.</p>';
        atualizarTotalComTaxa();
        return;
    }

    let html = '<ul class="list-group list-group-flush mb-2">';
    carrinho.forEach((item, idx) => {
        const opcTxt = item.opcao ? ` (${item.opcao})` : '';
        html += `
            <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2" style="background: transparent;">
                <div>
                    <strong class="small" style="color: #4a2e35;">${item.nome}${opcTxt}</strong><br>
                    <span class="text-muted small">${item.qtd}x R$ ${item.preco.toFixed(2).replace('.', ',')}</span>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="fw-bold small text-danger">R$ ${item.subtotal.toFixed(2).replace('.', ',')}</span>
                    <button class="btn btn-outline-danger btn-sm p-0 px-1" onclick="removerItem(${idx})">&times;</button>
                </div>
            </li>
        `;
    });

    html += '</ul>';
    container.innerHTML = html;
    atualizarTotalComTaxa();
}

function alternarTipoEntrega() {
    const tipo = document.getElementById('tipo_entrega').value;
    const bloco = document.getElementById('bloco_entrega');
    
    if (tipo === 'Entrega em Domicílio') {
        bloco.classList.remove('d-none');
        atualizarTaxaSelecionada();
    } else {
        bloco.classList.add('d-none');
        valorTaxaAtual = 0;
        nomeTaxaAtual = "Retirada na Loja";
        atualizarTotalComTaxa();
    }
}

function atualizarTaxaSelecionada() {
    const selectTaxa = document.getElementById('taxa_entrega');
    const optionSelecionada = selectTaxa.options[selectTaxa.selectedIndex];
    
    valorTaxaAtual = parseFloat(optionSelecionada.value);
    nomeTaxaAtual = optionSelecionada.getAttribute('data-nome');
    atualizarTotalComTaxa();
}

function atualizarTotalComTaxa() {
    const totalEl = document.getElementById('valor-total');
    let subtotalProdutos = 0;

    carrinho.forEach(item => {
        subtotalProdutos += item.subtotal;
    });

    const tipo = document.getElementById('tipo_entrega').value;
    if (tipo === 'Entrega em Domicílio') {
        atualizarTaxaSelecionada();
    } else {
        valorTaxaAtual = 0;
    }

    let totalGeral = subtotalProdutos + valorTaxaAtual;
    totalEl.innerText = `R$ ${totalGeral.toFixed(2).replace('.', ',')}`;
}

function abrirComprovante() {
    if (carrinho.length === 0) {
        alert('Seu carrinho está vazio! Adicione itens personalizados antes de enviar.');
        return;
    }

    const nome = document.getElementById('cliente_nome').value;
    if (!nome) {
        alert('Por favor, informe o seu nome.');
        return;
    }

    const tipoEntrega = document.getElementById('tipo_entrega').value;
    let endereco = "";
    
    if (tipoEntrega === 'Entrega em Domicílio') {
        endereco = document.getElementById('cliente_endereco').value;
        if (!endereco) {
            alert('Por favor, informe o endereço de entrega completo.');
            return;
        }
    }

    numeroPedidoGerado = '#' + Math.floor(1000 + Math.random() * 9000);
    document.getElementById('comp-id').innerText = numeroPedidoGerado;
    document.getElementById('comp-data').innerText = new Date().toLocaleString('pt-BR');
    document.getElementById('comp-cliente').innerText = nome;
    
    if (tipoEntrega === 'Entrega em Domicílio') {
        document.getElementById('comp-linha-endereco').style.display = 'block';
        document.getElementById('comp-endereco').innerText = endereco;
        document.getElementById('comp-linha-taxa').style.display = 'block';
        document.getElementById('comp-taxa').innerText = valorTaxaAtual.toFixed(2).replace('.', ',');
    } else {
        document.getElementById('comp-linha-endereco').style.display = 'none';
        document.getElementById('comp-linha-taxa').style.display = 'none';
    }

    document.getElementById('comp-pagamento').innerText = document.getElementById('forma_pagamento').value;

    let subtotalProdutos = 0;
    let itensHTML = '';
    carrinho.forEach(item => {
        subtotalProdutos += item.subtotal;
        const opc = item.opcao ? ` (${item.opcao})` : '';
        itensHTML += `<div style="display: flex; justify-content: space-between; font-size: 13px; margin-bottom: 3px;">
            <span>${item.qtd}x ${item.nome}${opc}</span>
            <span>R$ ${item.subtotal.toFixed(2).replace('.', ',')}</span>
        </div>`;
    });

    document.getElementById('comp-itens').innerHTML = itensHTML;

    let totalGeral = subtotalProdutos + valorTaxaAtual;
    document.getElementById('comp-total').innerText = `R$ ${totalGeral.toFixed(2).replace('.', ',')}`;

    document.getElementById('modalComprovante').style.display = 'flex';
}

function fecharComprovante() {
    document.getElementById('modalComprovante').style.display = 'none';
}

function enviarPedidoWhatsApp() {
    const nome = document.getElementById('cliente_nome').value;
    const cpf = document.getElementById('cliente_cpf').value;
    const tipoEntrega = document.getElementById('tipo_entrega').value;
    const endereco = document.getElementById('cliente_endereco').value;
    const data = document.getElementById('data_agendada').value;
    const horario = document.getElementById('horario_agendado').value;
    const pagamento = document.getElementById('forma_pagamento').value;

    let mensagem = `*NOVO PEDIDO ${numeroPedidoGerado} - ${window.LOJA.nome}*\n\n`;
    mensagem += `*Cliente:* ${nome}\n`;
    
    if (cpf.trim() !== "") {
        mensagem += `*CPF:* ${cpf}\n`;
    }

    mensagem += `*Entrega/Retirada:* ${tipoEntrega}\n`;
    
    if (tipoEntrega === 'Entrega em Domicílio') {
        mensagem += `*Endereço:* ${endereco}\n`;
        mensagem += `*Taxa de Entrega:* ${valorTaxaAtual > 0 ? 'R$ ' + valorTaxaAtual.toFixed(2).replace('.', ',') + ' (' + nomeTaxaAtual + ')' : 'Grátis'}\n`;
    }
    
    if (data) {
        mensagem += `*Data Agendada:* ${data} às ${horario}\n`;
    }
    
    mensagem += `*Forma de Pagamento:* ${pagamento}\n\n`;
    mensagem += `*ITENS DO PEDIDO:*\n`;

    let subtotalProdutos = 0;
    carrinho.forEach(item => {
        subtotalProdutos += item.subtotal;
        const opc = item.opcao ? ` (${item.opcao})` : '';
        mensagem += `- ${item.qtd}x ${item.nome}${opc}: R$ ${item.subtotal.toFixed(2).replace('.', ',')}\n`;
    });

    if (tipoEntrega === 'Entrega em Domicílio' && valorTaxaAtual > 0) {
        mensagem += `\n*Subtotal Produtos:* R$ ${subtotalProdutos.toFixed(2).replace('.', ',')}\n`;
        mensagem += `*Taxa de Entrega:* R$ ${valorTaxaAtual.toFixed(2).replace('.', ',')}\n`;
    }

    let totalGeral = subtotalProdutos + valorTaxaAtual;
    mensagem += `\n*TOTAL A PAGAR: R$ ${totalGeral.toFixed(2).replace('.', ',')}*`;

    const numeroWhatsApp = window.LOJA.whatsapp; 
    const url = `https://api.whatsapp.com/send?phone=${numeroWhatsApp}&text=${encodeURIComponent(mensagem)}`;
    
    fecharComprovante();
    window.open(url, '_blank');
}