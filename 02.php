<?php

class Animal {
    public string $nome;

    public function __construct(string $nome) {
        $this->nome = $nome;
    }

    public function fazerSom(): void {
        echo "{$this->nome}: Som genérico <br>";
    }
}

class Cachorro extends Animal {
    public function fazerSom(): void {
        echo "{$this->nome}: Au au! <br>";
    }
}

class Gato extends Animal {
    public function fazerSom(): void {
        echo "{$this->nome}: Miau! <br>";
    }
}


$cachorro = new Cachorro("Malu");
$gato = new Gato("Lunna");

$cachorro->fazerSom();
$gato->fazerSom();

?>
