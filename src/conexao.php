<?php
// ==========================================================================
// SOBELLAS PERSONALIZADOS — ligação com o banco de dados (MySQL)
// --------------------------------------------------------------------------
// Este arquivo é o ÚNICO lugar que fala com o banco de dados. O index.php
// não sabe (nem precisa saber) como a ligação funciona: ele só pede
// "me dá os produtos" e recebe a lista pronta. Isso se chama "separar
// as responsabilidades": cada arquivo cuida de uma parte do trabalho, e
// se um dia a loja mudar de banco de dados, só este arquivo muda.
// ==========================================================================

/**
 * conectarBanco() — abre a ligação com o MySQL e devolve um objeto PDO.
 *
 * O QUE É PDO?
 * PDO é o jeito moderno e recomendado do PHP para falar com bancos de
 * dados. Ele funciona com vários tipos de banco (MySQL, PostgreSQL...)
 * e facilita o uso de "consultas preparadas", que protegem contra
 * SQL injection (veja buscarProdutos() abaixo). O código antigo usava
 * mysqli com a consulta escrita direto na frase; funcionava, mas era
 * mais fácil de errar e de deixar brechas.
 *
 * O QUE É DSN?
 * DSN é o "endereço" do banco: o tipo (mysql), onde ele está (host),
 * qual banco usar (dbname) e o alfabeto (charset utf8mb4). O utf8mb4
 * é importante: sem ele, letras como "ç" e "ã" podem aparecer
 * estranhas na página. Ele também aceita emojis.
 *
 * E SE A LIGAÇÃO FALHAR?
 * O PDO lança uma exceção (um erro que o index.php captura com
 * try/catch). O visitante vê só uma mensagem amigável; o detalhe
 * técnico vai para o registro de erros do servidor (error_log),
 * sem expor nada a quem visita a loja.
 */
function conectarBanco(array $configBanco): PDO
{
    // Monta o endereço do banco com os dados vindos do config.php.
    $dsn = sprintf(
        'mysql:host=%s;dbname=%s;charset=utf8mb4',
        $configBanco['host'],
        $configBanco['nome']
    );

    // Opções da ligação:
    // - ERRMODE_EXCEPTION: se algo der errado, o PDO "avisa" com uma
    //   exceção, em vez de falhar em silêncio (o que esconderia o erro).
    // - FETCH_ASSOC: cada linha do resultado vem como um vetor com os
    //   nomes das colunas ('nome', 'preco'...), fácil de ler no código.
    $opcoes = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ];

    return new PDO($dsn, $configBanco['usuario'], $configBanco['senha'], $opcoes);
}

/**
 * buscarProdutos() — lê todos os produtos da tabela "produtos".
 *
 * O QUE É UMA CONSULTA PREPARADA (prepared statement)?
 * O prepare() manda a frase SQL para o banco ANTES, sem nenhum dado
 * junto. Depois o execute() roda a frase. Como os dados nunca se
 * misturam com o comando, ninguém consegue injetar código SQL no
 * meio da consulta — é o principal escudo contra SQL injection
 * (um ataque em que alguém tenta enfiar comandos dentro da consulta
 * para ler, apagar ou roubar dados do banco).
 *
 * Aqui a consulta não usa nenhum dado digitado pelo visitante, mas
 * usar prepare() sempre é o hábito certo: quando o projeto crescer
 * (busca por nome, filtro por categoria), a proteção já está no lugar.
 *
 * POR QUE "ORDER BY id"?
 * Sem ele, o banco pode devolver os produtos em qualquer ordem.
 * Com ORDER BY id, eles aparecem sempre na ordem em que foram
 * cadastrados — a loja fica previsível para você e para o cliente.
 */
function buscarProdutos(PDO $pdo): array
{
    $stmt = $pdo->prepare(
        'SELECT id, nome, categoria, preco, descricao, tem_opcao
         FROM produtos
         ORDER BY id'
    );
    $stmt->execute();

    return $stmt->fetchAll();
}
