<?php
// ==========================================================================
// SOBELLAS PERSONALIZADOS — arquivo de configurações
// --------------------------------------------------------------------------
// PARA QUE SERVE ESTE ARQUIVO?
// Aqui ficam TODAS as informações que mudam de uma loja para outra ou de
// um computador para outro: os dados da loja (nome, WhatsApp, endereço) e
// os dados do banco de dados. A ideia é simples: se precisar trocar o
// número do WhatsApp ou o endereço, você muda SÓ AQUI — e a mudança
// aparece na página inteira, porque o index.php lê tudo daqui.
//
// POR QUE SEPARAR ASSIM?
// Antes, esses dados estavam escritos no meio do index.php, misturados
// com o HTML. Separando, o código fica mais fácil de ler e muito mais
// difícil de quebrar sem querer ao editar uma coisa simples.
//
// SOBRE A SENHA DO BANCO (SEGURANÇA):
// Repare que a senha NÃO está escrita aqui. O código primeiro procura
// uma "variável de ambiente" (uma configuração do próprio computador ou
// servidor, chamada DB_PASS). Se ela não existir, usa o padrão do XAMPP
// local (usuário "root" sem senha), que só vale para testar no seu
// computador. Num servidor de verdade, a senha deve ser configurada
// como variável de ambiente — nunca escrita no código, porque código
// com senha pode vazar quando o projeto vai para o GitHub ou para
// um servidor.
// ==========================================================================

return [
    // --- Dados do banco de dados (MySQL do XAMPP) ---
    'banco' => [
        'host'    => getenv('DB_HOST') ?: 'localhost',     // onde está o banco (no seu PC)
        'nome'    => getenv('DB_NAME') ?: 'sobellas_db',   // nome do banco criado no phpMyAdmin
        'usuario' => getenv('DB_USER') ?: 'root',          // usuário padrão do XAMPP
        'senha'   => getenv('DB_PASS') ?: '',              // senha (vazia no XAMPP local)
    ],

    // --- Dados da loja (aparecem na página) ---
    'loja' => [
        'nome'   => 'SoBellas',
        'slogan' => 'Personalizando sua festa com amor e carinho',
        // ATENÇÃO: este número é FALSO (99999-9999 é um exemplo).
        // Os pedidos enviados pelo site iriam para lugar nenhum!
        // Troque pelo número real da loja (só números, com 55 + DDD).
        'whatsapp'           => '5581999999999',
        'whatsapp_formatado' => '(81) 99999-9999',
        // ATENÇÃO: só "Recife / PE" não é um endereço. Complete com
        // rua, número e bairro quando a loja tiver endereço fixo.
        'endereco' => 'Recife / PE',
        'horario'  => 'Segunda a Sábado, das 09h às 18h',
        // Nome que aparece no topo da mensagem do pedido no WhatsApp.
        'nome_pedido' => 'SOBELLAS PERSONALIZADOS',
        // Redes sociais
        'instagram'     => '@sobellas_personalizados',
        'instagram_url' => 'https://www.instagram.com/sobellas_personalizados',
    ],
];
