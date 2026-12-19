# 🎬 Cinema Metropolitano

Sistema web de **bilheteria de cinema**, feito para o atendente calcular no balcão o valor dos ingressos de cada cliente. O atendente preenche os dados da venda, e o sistema devolve o valor total a pagar, já com os descontos aplicados, ou o motivo de a venda ter sido bloqueada.

Desenvolvido com **HTML5, CSS3, JavaScript e PHP**, com toda a regra de negócio processada no servidor.

---

## 📋 Funcionalidades

- Cálculo do preço do ingresso conforme o tipo de sessão (2D, 3D ou VIP)
- Aplicação automática do desconto de **meia-entrada** ou da **terça promocional**, sempre o maior entre os dois
- Opção de **combo** (pipoca + refrigerante) por ingresso
- Venda de **1 a 6 ingressos** por atendimento
- **Bloqueio da venda** quando a idade do cliente é menor que a classificação indicativa do filme
- **Validação** de todos os campos do formulário, com mensagem de erro específica
- **Aviso dinâmico** "Apresente a carteirinha", exibido quando o cliente é estudante
- Resultado com **cores diferentes** para venda aprovada, bloqueada e erro de preenchimento
- Layout **responsivo**, adaptado para celular, tablet, notebook e monitor

---

## 💰 Regras de negócio

### Preço por sessão
| Sessão | Preço |
|---|---|
| 2D | R$ 28,00 |
| 3D | R$ 36,00 |
| VIP | R$ 50,00 |

### Descontos (aplicados só no ingresso)
| Desconto | Valor | Quem tem direito |
|---|---|---|
| Meia-entrada | 50% | Estudantes, menores de 12 anos e pessoas com 60 anos ou mais |
| Terça promocional | 20% | Todos os clientes, às terças-feiras |

> Os descontos **não se somam**: se o cliente tiver direito aos dois, vale apenas o maior (a meia-entrada).

### Combo
- Pipoca + refrigerante: **R$ 22,00 por ingresso**, sem desconto.

### Classificação indicativa
- O filme pode ser **Livre, 10, 12, 14, 16 ou 18**.
- Se a idade do cliente for menor que a classificação, a venda é **bloqueada**.

### Cálculo do total
```
Total = (preço do ingresso com desconto + combo) × quantidade
```

---

## ✅ Validações

| Situação | Mensagem |
|---|---|
| Idade vazia, negativa ou acima de 120 | ERRO de idade |
| Quantidade menor que 1 ou maior que 6 | ERRO de quantidade de ingresso |
| Sessão, classificação ou dia não selecionados | ERRO de seleção |
| Idade menor que a classificação do filme | Bloqueado por falta de idade adequada! |

Quando há erro, nenhum cálculo é feito, e apenas a mensagem é exibida.

---

## 🛠️ Tecnologias utilizadas

| Tecnologia | Uso no projeto |
|---|---|
| **HTML5** | Estrutura da página e formulário de venda |
| **CSS3** | Visual da página, cores dos resultados e responsividade com media queries |
| **JavaScript** | Exibição do aviso da carteirinha e controle do histórico do navegador |
| **PHP** | Recebimento dos dados (POST), validação, regras de negócio e cálculo do valor |

**Fontes:** Bebas Neue (título) e Poppins (textos), do Google Fonts.

---

## 📁 Estrutura de pastas

```
Cinema-Metropolitano/
├── index.php              # Funções, lógica PHP, formulário e resultado
├── includes/
│   ├── cabecalho.php      # <head>, link do CSS e cabeçalho da página
│   └── rodape.php         # Rodapé e link do JavaScript
└── assets/
    ├── css/
    │   └── style.css      # Estilos e media queries
    └── js/
        └── script.js      # Comportamento do aviso da carteirinha
```

---

## ⚙️ Funções PHP

| Função | O que faz | Retorno |
|---|---|---|
| `PrecoSessao($tipo)` | Devolve o preço base da sessão escolhida | Número |
| `MeiaEntrada($age, $est)` | Diz se o cliente tem direito à meia-entrada | `true` / `false` |
| `PermissaoClassi($idade, $class)` | Diz se o cliente pode assistir pela classificação | `true` / `false` |
| `PrecoFinalIngress($tipo, $age, $est, $dia)` | Calcula o preço de um ingresso com o maior desconto | Número |
| `FormatarReais($num)` | Formata um número como valor em reais (ex.: R$ 28,80) | Texto |

### Fluxo do processamento
1. O formulário envia os dados por **POST** para a própria página.
2. O PHP verifica se o formulário foi enviado e lê os campos.
3. Os dados são **validados**. Se houver erro, a mensagem é exibida.
4. A **classificação indicativa** é verificada. Se a idade não for suficiente, a venda é bloqueada.
5. O **preço** é calculado: ingresso com desconto + combo, multiplicado pela quantidade.
6. O resultado é exibido com uma **classe CSS** conforme o tipo (`aprovado`, `bloqueado` ou `erro`).

---

## ▶️ Como executar

**Pré-requisito:** PHP 8 ou superior instalado, ou o XAMPP.

### Opção 1: XAMPP
1. Copie a pasta do projeto para `C:\xampp\htdocs\`.
2. Abra o painel do XAMPP e inicie o **Apache**.
3. Acesse no navegador: `http://localhost/Cinema-Metropolitano/`

### Opção 2: servidor embutido do PHP
1. Abra o terminal na pasta do projeto.
2. Execute:
   ```bash
   php -S localhost:3000
   ```
3. Acesse no navegador: `http://localhost:3000`

> ⚠️ A página precisa ser aberta **pelo servidor** (`http://localhost/...`). Abrindo o arquivo direto, com dois cliques, o PHP não é executado.

---

## 🧪 Casos de teste

| # | Entrada | Resultado esperado |
|---|---|---|
| 1 | Idade em branco | ERRO de idade |
| 2 | Sessão em "Selecione" | ERRO de seleção |
| 3 | 2D, 13 anos, quarta, sem combo, 1 ingresso, filme 14 | Bloqueado por falta de idade adequada! |
| 4 | 3D, 20 anos, estudante, terça, com combo, 2 ingressos, filme 12 | Ingresso R$ 18,00 · Combo R$ 22,00 · Total **R$ 80,00** |
| 5 | VIP, 59 anos, terça, sem combo, 3 ingressos, filme 16 | Ingresso R$ 40,00 · Combo R$ 0,00 · Total **R$ 120,00** |

---

## 📚 Conceitos praticados

- Envio de formulários com o método **POST** e leitura com `$_POST`
- Verificação de envio e de caixas de marcar com `isset()`
- **Conversão de tipos** (casting) com `(int)`
- **Funções com parâmetros e retorno**, incluindo funções que chamam outras funções
- **Estruturas condicionais** (`if`, `else if`, `else`) e operadores lógicos (`&&`, `||`)
- Separação entre **lógica** (no topo do arquivo) e **exibição** (no HTML)
- Reaproveitamento de código com `include`
- Formatação de valores monetários com `number_format()`
- Manipulação do DOM e eventos em JavaScript (`addEventListener`, `classList`)
- Layout responsivo com **Flexbox** e **media queries**

---

## 👨‍💻 Autor

**Raphael Tinetti**
Estudante de Desenvolvimento de Software Multiplataforma (DSM) na FATEC Marília.

[GitHub](https://github.com/raphaeltinetti-creator)
