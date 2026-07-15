<?php 

use CursoCrud\Repositorio\ProdutoRepositorio;

require 'vendor/autoload.php';
require "src/conexao.php";

$produtosRepositorio = new ProdutoRepositorio($pdo);
$produtosRepositorio->deletar($_POST['id']);

header("Location: admin.php");