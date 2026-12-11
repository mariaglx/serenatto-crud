# Serenatto — CRUD de cardápio com relatório em PDF

Sistema em PHP para o cardápio de um café e bistrô fictício. A página pública mostra os produtos separados entre café da manhã e almoço, e a área administrativa permite cadastrar, editar e excluir produtos e gerar um relatório em PDF.

> Projeto desenvolvido em julho de 2026, durante os cursos de PHP para web da Alura.

## Funcionalidades

- Cardápio público com os produtos agrupados por tipo e ordenados por preço.
- Área administrativa com listagem de todos os produtos.
- Cadastro e edição de produtos com upload de imagem.
- Exclusão de produtos.
- Relatório em PDF com todos os produtos, gerado com Dompdf.

## Tecnologias

- **PHP 8** com orientação a objetos e autoload PSR-4 pelo Composer.
- **MySQL** com PDO.
- Padrão **Repository** (`ProdutoRepositorio`) separando o SQL do modelo (`Produto`).
- **Dompdf** para gerar o PDF.
- HTML, CSS e JavaScript no front-end.

## Como rodar

Requisitos: PHP 8 com `pdo_mysql`, Composer e MySQL.

1. Instale as dependências:

   ```bash
   composer install
   ```

2. Crie o banco com o script `1 - banco.sql`.

3. Configure a conexão por variáveis de ambiente. Os nomes estão em `.env.example`. Sem elas, o padrão é `root` sem senha em `localhost`:

   ```bash
   export DB_USER=root DB_PASSWORD=sua_senha
   ```

4. Suba o servidor e acesse `http://localhost:8080`. A área administrativa fica em `/admin.php`:

   ```bash
   php -S localhost:8080
   ```

## O que pratiquei

- Montar um CRUD completo com PDO e prepared statements.
- Organizar o código em modelo e repositório em vez de SQL espalhado pelas páginas.
- Receber e salvar arquivos enviados por formulário.
- Gerar documentos PDF a partir de HTML.
