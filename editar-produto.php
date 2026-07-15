<?php

use CursoCrud\Model\Produto;
use CursoCrud\Repositorio\ProdutoRepositorio;

require 'vendor/autoload.php';

require "src/conexao.php";

$produtosRepositorio = new ProdutoRepositorio($pdo);

if (isset($_POST['editar'])) {
  $produto = new Produto(
    $_POST['id'],
    $_POST['tipo'],
    $_POST['nome'],
    $_POST['descricao'],
    $_POST['preco'],
    null
  );

  if (($_FILES['imagem']['error'] == UPLOAD_ERR_OK)) {
    $produto->setImagem(uniqid() . $_FILES['imagem']['name']);
    move_uploaded_file($_FILES['imagem']['tmp_name'], $produto->getImagemUrl());
  }
  $produtosRepositorio->editar($produto);
  header("Location: admin.php");
} else {
  $produto = $produtosRepositorio->buscar($_GET['id']);
}

?>

<!doctype html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <meta name="viewport"
    content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  <link rel="stylesheet" href="css/reset.css">
  <link rel="stylesheet" href="css/index.css">
  <link rel="stylesheet" href="css/admin.css">
  <link rel="stylesheet" href="css/form.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="icon" href="img/icone-serenatto.png" type="image/x-icon">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;900&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600;700&display=swap" rel="stylesheet">
  <title>Serenatto - Editar Produto</title>
</head>

<body>
  <main>
    <section class="container-admin-banner">
      <img src="img/logo-serenatto-horizontal.png" class="logo-admin" alt="logo-serenatto">
      <h1>Editar Produto</h1>
      <img class="ornaments" src="img/ornaments-coffee.png" alt="ornaments">
    </section>
    <section class="container-form">
      <form method="post" enctype="multipart/form-data">

        <label for="nome">Nome</label>
        <input type="text" id="nome" name="nome" placeholder="Digite o nome do produto" value="<?= $produto->getNome(); ?>" required>

        <div class="container-radio">
          <div>
            <label for="cafe">Café</label>
            <input type="radio" id="cafe" name="tipo" value="Café" <?= $produto->getTipo() == "Café" ? "checked" : ""; ?>>
          </div>
          <div>
            <label for="almoco">Almoço</label>
            <input type="radio" id="almoco" name="tipo" value="Almoço" <?= $produto->getTipo() == "Almoço" ? "checked" : ""; ?>>
          </div>
        </div>

        <label for="descricao">Descrição</label>
        <input type="text" id="descricao" name="descricao" placeholder="Digite uma descrição" value="<?= $produto->getDescricao(); ?>" required>

        <label for="preco">Preço</label>
        <input type="text" id="preco" name="preco" placeholder="Digite uma preço" value="<?= number_format($produto->getPreco(), 2); ?>" required>

        <label for="imagem">Envie uma imagem do produto</label>
        <input type="file" name="imagem" accept="image/*" id="imagem" placeholder="Envie uma imagem">
        <input type="hidden" name="id" value="<?= $produto->getId() ?>">
        <input type="submit" name="editar" class="btn botao-cadastrar m-2" value="Editar produto" />
        <a class="btn btn-secondary m-2" href="admin.php">Voltar para página admin</a>
      </form>
    </section>
  </main>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.10.2/jquery.min.js" type="text/javascript"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-maskmoney/3.0.2/jquery.maskMoney.min.js" integrity="sha512-Rdk63VC+1UYzGSgd3u2iadi0joUrcwX0IWp2rTh6KXFoAmgOjRS99Vynz1lJPT8dLjvo6JZOqpAHJyfCEZ5KoA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha2/dist/js/bootstrap.bundle.min.js" integrity="sha384-qKXV1j0HvMUeCBQ+QVp7JcfGl760yU08IQ+GpUo5hlbpg51QRiuqHAJz8+BrxE/N" crossorigin="anonymous"></script>
  <script src="js/index.js"></script>
</body>

</html>