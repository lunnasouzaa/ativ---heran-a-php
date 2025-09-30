<?php

class Produto {
    public string $nome;
    public float $preco;

    public function __construct(string $nome, float $preco) {
        $this->nome = $nome;
        $this->preco = $preco;
    }

    public function exibirProduto(): void {
        echo "Produto: {$this->nome} <br>";
        echo "Preço: R$ {$this->preco} <br>";
    }
}

class Livro extends Produto {
    public string $autor;

    public function __construct(string $nome, float $preco, string $autor) {
        parent::__construct($nome, $preco);
        $this->autor = $autor;
    }

    public function exibirProduto(): void {
        parent::exibirProduto();
        echo "Autor: {$this->autor} <br><br>";
    }
}

class DVD extends Produto {
    public int $duracao;

    public function __construct(string $nome, float $preco, int $duracao) {
        parent::__construct($nome, $preco);
        $this->duracao = $duracao;
    }

    public function exibirProduto(): void {
        parent::exibirProduto();
        echo "Duração: {$this->duracao} minutos <br><br>";
    }
}

$livro = new Livro("O Senhor dos Anéis", 89.90, "J.R.R. Tolkien");
$dvd = new DVD("Show da Banda X", 49.90, 150);

$livro->exibirProduto();
$dvd->exibirProduto();

?>
