# FinanceFlow 💰

**FinanceFlow --- Sistema de Gestão Financeira**

## 📄 Visão Geral

FinanceFlow é um sistema de gestão financeira simples, pensado para
ajudar usuários a controlar contas, transações e relatórios de
despesas/receitas. O projeto foi desenvolvido com PHP e oferece páginas
para criação/edição de contas, registro de movimentações e visualização
de relatórios.

## 🧰 Funcionalidades

-   Criação de contas.
-   Edição das contas existentes.
-   Registro de transações (despesas ou receitas).
-   Visualização de relatórios com histórico de transações.
-   Interface com navegação (menu/navbar) para fácil acesso às funções.

## 🚀 Estrutura de Arquivos (resumida)

-   `index.php` --- página principal / dashboard.
-   `conta-create.php` --- formulário para criar nova conta.
-   `conta-edit.php` --- formulário para editar conta existente.
-   `acoes.php` / `conexao.php` --- lógica de backend / conexão com
    banco de dados.
-   `relatorios.php` --- geração / visualização de relatórios de
    transações.
-   `navbar.php`, `mensagem.php` --- componentes de interface.

## 🛠️ Requisitos / Pré‑requisitos

-   Servidor web com suporte a PHP.
-   Banco de dados MySQL.
-   Configurar dados de conexão em `conexao.php`.

## 🔧 Instalação / Setup

1.  Clone o repositório:

    ``` bash
    git clone https://github.com/KleybsonF/FinanceFlow.git
    ```

2.  Configure seu ambiente (XAMPP/WAMP/LAMP).

3.  Ajuste `conexao.php`.

4.  Acesse via navegador.

