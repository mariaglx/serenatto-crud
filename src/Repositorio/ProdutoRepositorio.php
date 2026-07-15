<?php

namespace CursoCrud\Repositorio;

use CursoCrud\Model\Produto;
use PDO;

class ProdutoRepositorio
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function formarObjeto(array $dados)
    {
        return new Produto(
            $dados['id'],
            $dados['tipo'],
            $dados['nome'],
            $dados['descricao'],
            $dados['preco'],
            $dados['imagem']
        );
    }

    public function opcoesCafe(): array
    {
        $sqlCafe = "SELECT * FROM produtos WHERE tipo = 'Café' ORDER BY preco;";
        $stmt = $this->pdo->query($sqlCafe);
        $produtosCafe = $stmt->fetchAll(pdo::FETCH_ASSOC);

        $dadosCafe = array_map(function ($cafe) {
            return $this->formarObjeto($cafe);
        }, $produtosCafe);
        return $dadosCafe;
    }

    public function opcoesAlmoco(): array
    {
        $sqlAlmoco = "SELECT * FROM produtos WHERE tipo = 'Almoço' ORDER BY preco;";
        $stmt = $this->pdo->query($sqlAlmoco);
        $produtosAlmoco = $stmt->fetchAll(pdo::FETCH_ASSOC);

        $dadosAlmoco = array_map(function ($almoco) {
            return $this->formarObjeto($almoco);
        }, $produtosAlmoco);
        return $dadosAlmoco;
    }

    public function deletar(int $id)
    {
        $sql = "DELETE FROM produtos WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':id', $id);
        $stmt->execute();
    }

    public function salvar(Produto $produto)
    {
        $sql = "INSERT INTO produtos (tipo, nome, descricao, preco, imagem) VALUES (:tipo, :nome, :descricao, :preco, :imagem);";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':tipo', $produto->getTipo());
        $stmt->bindValue(':nome', $produto->getNome());
        $stmt->bindValue(':descricao', $produto->getDescricao());
        $stmt->bindValue(':preco', $produto->getPreco());
        $stmt->bindValue(':imagem', $produto->getImagem());
        $stmt->execute();
    }

    public function buscar(int $id)
    {
        $sql = "SELECT * FROM produtos WHERE id = :id;";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':id', $id);
        $stmt->execute();

        $dados = $stmt->fetch(PDO::FETCH_ASSOC);
        return $this->formarObjeto($dados);
    }

        public function buscarTodos(): array
    {
        $sqlOpcoes = "SELECT * FROM produtos ORDER BY preco, tipo;";
        $stmt = $this->pdo->query($sqlOpcoes);
        $produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $dadosProdutos = array_map(function ($produto) {
            return $this->formarObjeto($produto);
        }, $produtos);
        return $dadosProdutos;
    }

    public function editar(Produto $produto)
    {
        $sql = "UPDATE produtos SET tipo = :tipo, nome = :nome, descricao = :descricao, 
        preco = :preco WHERE id = :id;";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':nome', $produto->getNome());
        $stmt->bindValue(':tipo', $produto->getTipo());
        $stmt->bindValue(':descricao', $produto->getDescricao());
        $stmt->bindValue(':preco', $produto->getPreco());
        $stmt->bindValue(':id', $produto->getId());
        $stmt->execute();

        if($produto->getImagem()!== 'logo-serenatto.png') {
            $this->atualizarFoto($produto);
        }
    }

    public function atualizarFoto (Produto $produto) {
        $sql = "UPDATE produtos SET imagem = :imagem WHERE id = :id;";
        $stmt = $this->pdo->prepare($sql);
         $stmt->bindValue(':imagem', $produto->getImagem());
         $stmt->bindValue(':id', $produto->getId());
         $stmt->execute();
    }
}
