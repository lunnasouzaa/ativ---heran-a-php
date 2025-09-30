<?php

class Funcionario {
    public string $nome;
    public float $salario;

    public function __construct(string $nome, float $salario) {
        $this->nome = $nome;
        $this->salario = $salario;
    }

    public function exibirDados(): void {
        echo "Nome: {$this->nome} <br>";
        echo "Salário: R$ {$this->salario} <br>";
    }
}

class Gerente extends Funcionario {
    public string $departamento;

    public function __construct(string $nome, float $salario, string $departamento) {
        parent::__construct($nome, $salario);
        $this->departamento = $departamento;
    }

    public function exibirDados(): void {
        parent::exibirDados();
        echo "Departamento: {$this->departamento} <br><br>";
    }
}

class Programador extends Funcionario {
    public string $linguagem;

    public function __construct(string $nome, float $salario, string $linguagem) {
        parent::__construct($nome, $salario);
        $this->linguagem = $linguagem;
    }

    public function exibirDados(): void {
        parent::exibirDados();
        echo "Linguagem: {$this->linguagem} <br><br>";
    }
}


$gerente = new Gerente("Isabella", 9500, "Marketing");
$programador = new Programador("Julia", 7200, "JavaScript");

$gerente->exibirDados();
$programador->exibirDados();

?>
