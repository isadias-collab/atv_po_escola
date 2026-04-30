<?php
class pessoa {
    public $nome;
    public $idade;

    private $cpf;

    public function __construct($nome, $idade, $cpf) {
        $this->nome = $nome;
        $this->idade = $idade;
        $this->cpf = $cpf;
    }

    public function mostrarcpf() {
        return $this->cpf;
    }

    public function falar() {
        echo $this->nome . " esta falando.<br>";
    }
}

// aluno
class aluno extends pessoa {
    public $curso;

    public function __construct($nome, $idade, $cpf, $curso) {
        parent::__construct($nome, $idade, $cpf);
        $this->curso = $curso;
    }

    public function falar() {
        echo "aluno {$this->nome}: estou estudando {$this->curso}.<br>";
    }
}

// professor
class professor extends pessoa {
    public $materia;

    public function __construct($nome, $idade, $cpf, $materia) {
        parent::__construct($nome, $idade, $cpf);
        $this->materia = $materia;
    }

    public function falar() {
        echo "professor {$this->nome}: hoje teremos aula de {$this->materia}.<br>";
    }
}

// diretor
class diretor extends pessoa {
    public $escola;

    public function __construct($nome, $idade, $cpf, $escola) {
        parent::__construct($nome, $idade, $cpf);
        $this->escola = $escola;
    }

    public function falar() {
        echo "diretor {$this->nome}: bem-vindos a {$this->escola}.<br>";
    }
}

// funcionario
class funcionario extends pessoa {
    public $funcao;

    public function __construct($nome, $idade, $cpf, $funcao) {
        parent::__construct($nome, $idade, $cpf);
        $this->funcao = $funcao;
    }

    public function falar() {
        echo "funcionario {$this->nome}: minha funcao e {$this->funcao}.<br>";
    }
}


$aluno1 = new aluno("lucas", 17, "111.111.111-11", "informatica");
$aluno2 = new aluno("maria", 18, "222.222.222-22", "administracao");

$professor1 = new professor("carlos", 40, "333.333.333-33", "matematica");

$diretor1 = new diretor("roberto", 50, "444.444.444-44", "escola tecnica");

$funcionario1 = new funcionario("joao", 30, "555.555.555-55", "secretario");


$aluno1->falar();
$aluno2->falar();
$professor1->falar();
$diretor1->falar();
$funcionario1->falar();


echo "<br>cpf protegido: ";
echo $aluno1->mostrarcpf();

?>