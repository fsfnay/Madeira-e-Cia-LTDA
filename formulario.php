<?php
    // Verifica se os dados do formulário foram enviados pelo Método POST
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Armazenamento dos dados enviados pelo formulário
    $nome = $_POST["txtNome"];
    $valorCompra = $_POST["txtValorCompra"];
    $formaPagamento = $_POST["cmbPag"];

    // Inicialização da variável de desconto
    $desconto = 0;

        // Verificação da forma de pagamento e cálculo do desconto
        if ($formaPagamento == "cartaoCredito") {
            // Cartão de crédito não possui desconto
            $desconto = 0;
            $mensagem = "Sua compra foi realizada com CARTÃO DE CŔEDITO. Não há opção de desconto.";
        } elseif ($formaPagamento == "boleto") {
            // CORREÇÃO: no código original, o boleto recebia 10%, porém o correto é 8%
            $desconto = $valorCompra * 0.08;
            $mensagem = "Sua compra foi realizada com BOLETO. Você ganhou 8% de desconto.";
        } elseif ($formaPagamento == "deposito") {
            // CORREÇÃO: no código original, o depósito recebia 8%, porém o correto é 10%
            $desconto = $valorCompra * 0.10;
            $mensagem = "Sua compra foi realizada com DEPÓSITO. Você ganhou 10% de desconto.";
        } else {
            // Mensagem exibida caso a forma de pagamento não seja reconhecida
            $mensagem = "Forma de pagamento inválida."; }

        // Cálculo do valor final após o desconto
        $valorFinal = $valorCompra - $desconto;

    // Formatação dos valores para exibição com duas casas decimais
    $valorCompraFormatado = number_format($valorCompra, 2, ',', '.');
    $descontoFormatado = number_format($desconto, 2, ',', '.');
    $valorFinalFormatado = number_format($valorFinal, 2, ',', '.'); }

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Fonte Nunito -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">

    <title>Madeira e Cia Ltda.</title>

    <style>
        /* Configuração geral */
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box; }
            body {
                font-family: "Nunito", sans-serif;
                background-color: #f6eee4;
                color: #404143;
                min-height: 100vh;
                display: flex;
                flex-direction: column; }

        /* Área principal */
            .container {
                width: 100%;
                max-width: 650px;
                margin: auto;
                padding: 20px 20px; }

        /* Área que contém o formulário */
            .card {
                background-color: #fffaf5;
                padding: 40px;
                border-radius: 20px;
                box-shadow: 0 5px 20px rgba(73, 45, 28, 0.25); }

        /* Título principal */
            h1 {
                text-align: center;
                color: #5f3a22;
                margin-bottom: 8px;
                font-size: 40px;
                font-weight: 800; }

        /* Slogan promocional */
            .subtitulo {
                text-align: center;
                color: #a35d32;
                margin-bottom: 30px;
                font-size: 24px;
                font-weight: 600; }

        /* Organização dos campos */
            .cliente, .valorCompra, .pagamento {
                margin-bottom: 25px; }

        /* Textos dos campos */
            label {
                display: block;
                margin-bottom: 8px;
                font-weight: 700;
                font-size: 18px;
                color: #404143; }

        /* Campos de preenchimento */
            input, select {
                width: 100%;
                padding: 15px;
                border: 1px solid #a35d32;
                border-radius: 15px;
                font-family: "Nunito", sans-serif;
                font-size: 18px;
                background-color: #ffffff;
                color: #404143; }
            input::placeholder {
                color: #404143;
                opacity: 1; }

        /* Destaque dos campos quando selecionados */
            input:focus, select:focus {
                outline: none;
                border-color: #a35d32; }

        /* Botão */
            button {
                width: 100%;
                padding: 15px;
                border: none;
                border-radius: 15px;
                background-color: #5f3a22;
                color: #ffffff;
                font-family: "Nunito", sans-serif;
                font-size: 18px;
                font-weight: 700;
                cursor: pointer; }

        /* Efeito ao passar o mouse sobre o botão */
            button:hover {
                background-color: #a35d32; }

        /* Área de exibição do resultado */
            .resultado {
                margin-top: 20px;
                padding: 20px;
                background-color: #fffaf5;
                border-radius: 15px;
                font-size: 20px; }
            .resultado p {
                margin-bottom: 10px;
                text-align: center; }
            .resultado p:first-child, .resultado p:nth-child(2), .resultado p:last-child {
                margin-bottom: 0;
                font-weight: 750;
                color: #5f3a22; }

        /* Rodapé */
            footer {
                text-align: center;
                padding: 15px;
                color: #5f3a22;
                font-size: 20px; }

    </style>
</head>

<body>

    <main class="container">

        <section class="card">

            <h1>PROMOÇÃO DE ANIVERSÁRIO</h1>

            <div class="resultado">
                <p>Olá, <?php echo $nome; ?>!</p><br>
                <p><?php echo $mensagem; ?></p><br>
                <p>VALOR DA COMPRA: R$ <?php echo $valorCompraFormatado; ?></p><br>
                <p>DESCONTO: R$ <?php echo $descontoFormatado; ?></p><br>
                <p>VALOR FINAL: R$ <?php echo $valorFinalFormatado; ?></p></div>

        </section>

    </main>

    <footer>
        Madeira e Cia Ltda. © 2026
    </footer>

</body>
</html>



<!-- COMENTÁRIO REFLEXIVO:

Para a realização da atividade, primeiro analisei o código fornecido e identifiquei que os percentuais de desconto do boleto e do depósito estavam incorretos.

Corrigi o boleto para 8% e o depósito para 10%, mantendo o cartão de crédito sem desconto, conforme o enunciado da atividade.

Além disso, adicionei mensagens mais detalhadas para cada forma de pagamento, informando ao cliente sobre o desconto aplicado.

Também acrescentei o cálculo do valor final da compra, subtraindo o desconto do valor original, e utilizei a função number_format() para exibir os valores com duas casas decimais e no formato da moeda brasileira.

Para criar o formulário, utilizei HTML para organizar os campos de nome, valor da compra e forma de pagamento.

Depois, utilizei CSS para personalizar a aparência da página, buscando um layout agradável, organizado e que se relacionasse à identidade a loja.

Por fim, utilizei o método POST para enviar os dados do formulário ao arquivo PHP, onde a forma de pagamento é verificada e o desconto correspondente é calculado.

Assim, o resultado apresentado ao cliente mostra o valor da compra, o desconto aplicável e o valor final. -->