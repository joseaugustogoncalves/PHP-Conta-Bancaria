<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conta Jovem | Banco Horizonte</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <main class="pagina">
        <section class="apresentacao">
            <p class="marca">BANCO HORIZONTE</p>
            <h1>Conta Jovem</h1>
            <p>Abre a tua primeira conta e começa hoje a construir o teu futuro.</p>
            <div class="destaque">
                <strong>10% de bónus</strong>
                <span>sobre o primeiro depósito para clientes com menos de 18 anos.</span>
            </div>
        </section>

        <section class="cartao">
            <p class="etapa">PASSO 1 DE 2</p>
            <h2>Dados do novo cliente</h2>

            <form action="validar.php" method="POST">
                <label for="nome">Nome completo</label>
                <input type="text" id="nome" placeholder="Ex.: Maria Silva">

                <label for="email">Email</label>
                <input type="email" id="email" placeholder="Ex.: maria@email.pt">

                <div class="linha">
                    <div>
                        <label for="idade">Idade</label>
                        <input type="number" id="idade" placeholder="Ex.: 16">
                    </div>

                    <div>
                        <label for="deposito">Depósito inicial (€)</label>
                        <input type="number" id="deposito" step="0.01" placeholder="Ex.: 100.00">
                    </div>
                </div>

                <button type="submit">Simular abertura da conta</button>
            </form>
        </section>
    </main>
</body>

</html>