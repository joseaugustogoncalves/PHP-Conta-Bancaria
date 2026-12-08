<?php

// 1. Variáveis que vão receber os dados enviados pelo formulário.
$nome = '';
$email = '';
$idade = 0;
$depositoInicial = 0.0;

// TODO: obter os quatro valores através de $_POST e aplicar trim().
// TODO: converter a idade para int e o depósito para float.

/**
 * Cria os dados da nova conta e calcula o benefício Conta Jovem.
 * O resultado é devolvido num array associativo com as seguintes chaves:
 * [
    'titular' => ..., 
    'tipo_conta' => ...,
    'taxa_bonus' => ...,
    'valor_bonus' => ...,
    'deposito' => ...,
    'saldo_inicial' => ...,
    'mensagem' => ...
]
 */
function criarContaJovem(string $nome, int $idade, float $deposito): array
{
    $taxaBonus = 0.0;
    $tipoConta = '';
    $mensagem = '';

    // TODO: se a idade for inferior a 18, aplicar a taxa de 10%.
    // TODO: definir o tipo de conta e a mensagem para cada situação.

    $valorBonus = 0.0; // TODO: calcular o valor do bónus.
    $saldoInicial = 0.0; // TODO: somar o depósito e o bónus.

    // TODO: devolver um array associativo com todos os resultados.
    return [];
}

// TODO: chamar criarContaJovem() e guardar o resultado em $conta.
$conta = [];

?>
<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado | Conta Jovem</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <main class="pagina resultado">
        <section class="apresentacao">
            <p class="marca">BANCO HORIZONTE</p>
            <h1>Simulação concluída</h1>
            <!-- TODO: mostrar aqui a mensagem devolvida pela função. -->
            <p>Mensagem da simulação</p>
        </section>

        <section class="cartao">
            <p class="etapa">PASSO 2 DE 2</p>
            <h2>Resumo da nova conta</h2>

            <form>
                <label for="nome">Titular</label>
                <input type="text" id="nome" value="" readonly>

                <label for="email">Email</label>
                <input type="text" id="email" value="" readonly>

                <div class="linha">
                    <div>
                        <label for="idade">Idade</label>
                        <input type="text" id="idade" value="" readonly>
                    </div>
                    <div>
                        <label for="tipo">Tipo de conta</label>
                        <input type="text" id="tipo" value="" readonly>
                    </div>
                </div>

                <label for="deposito">Depósito realizado</label>
                <input type="text" id="deposito" value="" readonly>

                <label for="taxa">Taxa de bónus</label>
                <input type="text" id="taxa" value="" readonly>

                <label for="bonus">Valor do bónus</label>
                <input type="text" id="bonus" value="" readonly>

                <label for="saldo">Saldo inicial</label>
                <input class="saldo" type="text" id="saldo" value="" readonly>
            </form>

            <a class="voltar" href="signup.php">← Fazer nova simulação</a>
        </section>
    </main>
</body>

</html>