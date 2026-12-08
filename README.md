# Conta Jovem — Formulários e PHP

Exercício prático de introdução à submissão de formulários HTML para PHP através do método `POST`.

## Cenário

O Banco Horizonte lançou a **Conta Jovem**, destinada a clientes com menos de 18 anos.

Para incentivar a poupança, o banco oferece um bónus correspondente a **10% do depósito inicial** aos clientes menores de idade. Os clientes com 18 anos ou mais podem abrir a conta, mas não recebem o bónus.

Exemplos:

| Idade | Depósito | Bónus | Saldo inicial |
|---:|---:|---:|---:|
| 16 anos | 100,00 € | 10,00 € | 110,00 € |
| 18 anos | 100,00 € | 0,00 € | 100,00 € |
| 25 anos | 250,00 € | 0,00 € | 250,00 € |

## Objetivos

No final do exercício, o aluno deverá conseguir:

- criar um formulário HTML;
- enviar dados através do método `POST`;
- obter dados com `$_POST`;
- remover espaços com `trim()`;
- converter valores para `int` e `float`;
- criar e chamar uma função PHP;
- devolver vários resultados numa estrutura associativa;
- apresentar dados PHP em HTML;
- bloquear campos com o atributo `readonly`.

## Estrutura do repositório

```text
conta-jovem-php/
├── README.md
├── .gitignore
├── starter/
│   ├── signup.php
│   ├── validar.php
│   └── style.css
```

- `starter/`: versão incompleta para os alunos.

## Enunciado

Desenvolve uma pequena aplicação para simular a abertura de uma Conta Jovem.

### Página `signup.php`

O formulário deve solicitar:

1. nome do cliente;
2. endereço de email;
3. idade;
4. depósito inicial.

O formulário já está construído. 
Acrescenta os atributos necessários para que os dados sejam enviados para `validar.php` através do método `POST`.

Usa obrigatoriamente estes nomes:

|---|---|
| Nome | `nome` |
| Email | `email` |
| Idade | `idade` |
| Depósito inicial | `deposito` |

### Página `validar.php`

1. Declara as variáveis `$nome`, `$email`, `$idade` e `$depositoInicial`.
2. Obtém os valores enviados em `$_POST`.
3. Aplica `trim()` a todos os valores recebidos.
4. Converte a idade para inteiro.
5. Converte o depósito para decimal.
6. Completa a função `criarContaJovem()`.
7. Chama a função e guarda o resultado em `$conta`.
8. Apresenta os dados num formulário com campos `readonly`.

Não devem ser feitas validações. Assume que o utilizador preenche corretamente todos os campos.

## Função obrigatória

Completa a função com a seguinte assinatura:

```php
function criarContaJovem(string $nome, int $idade, float $deposito): array
```

A função deve:

1. começar com uma taxa de bónus igual a zero;
2. verificar se a idade é inferior a 18 anos;
3. atribuir uma taxa de `0.10` aos menores de idade;
4. calcular o valor do bónus;
5. calcular o saldo inicial;
6. criar uma mensagem adequada à idade;
7. devolver um array associativo com as chaves:

```php
[
    'titular' => ..., 
    'tipo_conta' => ...,
    'taxa_bonus' => ...,
    'valor_bonus' => ...,
    'deposito' => ...,
    'saldo_inicial' => ...,
    'mensagem' => ...
]
```

Não é permitido calcular o bónus diretamente no HTML.

## Desafio adicional

Sem alterar a função, apresenta a taxa de bónus como percentagem. Por exemplo, o valor `0.10` deve aparecer como `10%`.

Apresenta também os valores monetários no formato português:

```php
number_format($valor, 2, ',', '.') . ' €'
```

## Executar com o servidor interno do PHP

Abre um terminal na pasta do projeto e executa uma das versões.

Versão dos alunos:

```bash
cd starter
php -S localhost:8000
```

Solução:

```bash
cd solucao
php -S localhost:8000
```

Depois abre no navegador:

```text
http://localhost:8000/signup.php
```

Para terminar o servidor, pressiona `Ctrl + C`.

## Criar o repositório Git

No terminal, entra na pasta `conta-jovem-php` e executa:

```bash
git init
git add .
git commit -m "Projeto inicial da Conta Jovem"
git branch -M main
```

Cria no GitHub um repositório vazio chamado `conta-jovem-php`. Não adiciones outro README, `.gitignore` ou licença durante a criação.

Liga a pasta local ao repositório. Substitui `UTILIZADOR` pelo teu nome de utilizador:

```bash
git remote add origin https://github.com/UTILIZADOR/conta-jovem-php.git
git push -u origin main
```

## Entrega

O aluno deve entregar o endereço do repositório GitHub. O repositório deve conter os ficheiros completos da pasta `starter` e, pelo menos, dois commits:

1. projeto inicial;
2. exercício concluído.

Exemplo para o segundo commit:

```bash
git add .
git commit -m "Concluir processamento da Conta Jovem"
git push
```

## Critérios de verificação

- O formulário usa `method="POST"`.
- Os quatro campos possuem o atributo `name` correto.
- `validar.php` recebe os quatro valores através de `$_POST`.
- É usado `trim()` nos dados recebidos.
- A função possui parâmetros e tipo de retorno.
- A função devolve um array associativo.
- Menores de 18 anos recebem exatamente 10% de bónus.
- O resultado é apresentado em campos `readonly`.
- Os valores monetários são apresentados com duas casas decimais.

