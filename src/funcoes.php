<?php
// ==========================================================================
// SOBELLAS PERSONALIZADOS — funções auxiliares ("ferramentas" usadas na página)
// --------------------------------------------------------------------------
// Aqui ficam funções pequenas que o index.php usa o tempo todo.
// Uma função é como uma receita: você escreve uma vez e usa quantas
// vezes quiser, sem repetir o mesmo código em vários lugares.
// ==========================================================================

/**
 * esc() — protege um texto antes de mostrar na página (contra XSS).
 *
 * O QUE É XSS?
 * XSS é um ataque em que alguém consegue enfiar código malicioso dentro
 * de uma página. Exemplo: se um produto for cadastrado com o nome
 * "<script>codigo-ruim</script>", e a página mostrar esse nome sem
 * proteção, o código seria executado no navegador de quem visita a
 * loja. Isso pode roubar dados ou enganar o visitante.
 *
 * COMO ISTO PROTEGE?
 * htmlspecialchars() transforma os caracteres perigosos em texto comum:
 *   < vira &lt;     > vira &gt;     " vira &quot;
 *   ' vira &#039;   & vira &amp;
 * Assim, o nome do produto aparece só como texto na tela, sem executar
 * nada. REGRA DE OURO: tudo que vem do banco de dados e vai para a
 * tela precisa passar por esc().
 */
function esc($texto): string
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

/**
 * jsTexto() — prepara um texto do PHP para usar dentro do JavaScript.
 *
 * O PROBLEMA QUE ISTO RESOLVE:
 * O botão "Adicionar" chama uma função JavaScript passando o nome do
 * produto. O código antigo usava addslashes() para isso, mas addslashes
 * não protege contra tudo: um nome com aspa simples, aspa dupla ou
 * código malicioso podia quebrar o botão — ou pior, executar código
 * no navegador de quem visita a loja.
 *
 * COMO FUNCIONA (duas camadas de proteção):
 * 1. json_encode() transforma o texto num texto válido de JavaScript
 *    (com aspas duplas e os caracteres especiais escapados do jeito
 *    certo para o JavaScript entender).
 * 2. htmlspecialchars() protege esse resultado para ele viver dentro
 *    de um atributo HTML (o onclick="..."), sem quebrar o HTML.
 * Usar as duas camadas juntas é o jeito certo e seguro de passar
 * dados do PHP para o JavaScript.
 */
function jsTexto($texto): string
{
    return htmlspecialchars(
        json_encode((string) $texto, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        ENT_QUOTES,
        'UTF-8'
    );
}

/**
 * brl() — formata um número como dinheiro brasileiro.
 *
 * Ex.: 45.5 vira "45,50". O number_format() coloca 2 casas decimais,
 * usa vírgula para os centavos e ponto para os milhares, do jeito
 * que usamos no Brasil. O (float) garante que o valor é um número
 * de verdade antes de formatar.
 */
function brl($valor): string
{
    return number_format((float) $valor, 2, ',', '.');
}
