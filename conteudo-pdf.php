<?php

use CursoCrud\Repositorio\ProdutoRepositorio;

require "vendor/autoload.php";
require "src/conexao.php";

$produtoRepositorio = new ProdutoRepositorio($pdo);
$dadosProdutos = $produtoRepositorio->buscarTodos();

$caminhoDaLogo = __DIR__ . DIRECTORY_SEPARATOR . 'img' . DIRECTORY_SEPARATOR . 'icone-serenatto.png';

?>
<html>

<head>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            margin: 20px;
        }

        .header-container {
            width: 100%;
            display: block;
        }

        .titulo-container {
            float: left;
            width: 60%;
        }

        .logo-container {
            float: right;
            width: 40%;
            text-align: right;
        }

        .logo {
            width: 50px;
        }
        .clearfix {
            clear: both;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table th,
        table td {
            border: 1px solid #EBC181;
        }

        table th {
            background-color: #EBC181;
            color: #000000;
            font-weight: bold;
            font-size: 18px;
            text-align: left;
            padding: 11px 8px;
        }

        table td {
            color: #000000;
            font-size: 18px;
            padding: 8px;
        }
    </style>
</head>

<body>
    <header class="header-container">
        <div class="titulo-container">
            <h2>Relatório de Produtos</h2>
        </div>
        <div class="logo-container">
            <img src="<?= $caminhoDaLogo; ?>" class="logo">
        </div>
        <!-- Div obrigatória para o conteúdo debaixo não subir para o cabeçalho -->
        <div class="clearfix"></div>
    </header>
    <table>
        <thead>
            <tr>
                <th>Produto</th>
                <th>Tipo</th>
                <th>Descricão</th>
                <th>Valor</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($dadosProdutos as $produto): ?>
                <tr>
                    <td><?= $produto->getNome() ?></td>
                    <td><?= $produto->getTipo() ?></td>
                    <td><?= $produto->getDescricao() ?></td>
                    <td><?= $produto->getPrecoFormatado() ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>

</html>